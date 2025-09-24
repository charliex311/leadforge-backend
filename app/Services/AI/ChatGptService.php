<?php

namespace App\Services\AI;

use App\Jobs\FetchRunnerResultJob;
use App\Models\AiAssistant;
use App\Models\AiThread;
use App\Models\AiThreadMessage;
use App\Repositories\AiAssistant\AiThreadMessageRepository;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class ChatGptService
{
    function createAssistant(Model $model)
    {
        // Implementation here
        try {
            $response = Http::withToken(config('services.chat-gpt.key'))->withHeader('OpenAI-Beta', 'assistants=v2')
                ->post('https://api.openai.com/v1/assistants', [
                    'instructions' => config('prompts.initial_input'),
                    'name' => $model->name . ' Assistant',
                    'tools' => [['type' => 'code_interpreter'], ['type' => 'file_search']],
                    'model' => 'gpt-4o',
                ]);

            if ($response->ok()) {
                return $response->json();
            } else {
                throw new \Exception('Assistant creation failed: ' . $response->body());
            }
            return null;
        } catch (\Exception $e) {
            //Here throw an error so that the previous transaction can be rolled back
            throw $e;
        }
    }

    function deleteAssistant(AiAssistant $assistant)
    {
        try {
            $response = Http::retry(3, 100)->withToken(config('services.chat-gpt.key'))->withHeader('OpenAI-Beta', 'assistants=v2')
                ->delete('https://api.openai.com/v1/assistants/' . $assistant->assistant_id, []);

            if ($response->ok()) {
                return true;
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function syncThread(AiThread $chat)
    {
        // Check if the thread exists on the Chat, create if dont
        if (! $chat->thread_id) {
            // Create a thread
            // $response = $this->createThread();
            // $chat->thread_id = $response['id'] ?? null;
            // $chat->save();
        }
    }

    public function createThread(AiAssistant $assistant, bool $shouldRollbackAssistantOnFailure = false)
    {
        try {
            $response = Http::withToken(config('services.chat-gpt.key'))->withHeader('OpenAI-Beta', 'assistants=v2')
                ->post('https://api.openai.com/v1/threads', [
                    'metadata' => [
                        'thread_type' => AiThread::THREAD_TYPE_MIDDLEWARE,
                        'assistant_id' => $assistant->assistant_id,
                    ],
                ]);

            if ($response->ok()) {
                return $response->json();
            } else {
                //Here when the thread creation failed, delete the assistant too based on the params flag.
                $this->deleteAssistant($assistant);
                throw new \Exception('Thread creation failed: ' . $response->body());
            }

            return null;
        } catch (\Exception $e) {
            //Here when the thread creation failed, delete the assistant too based on the params flag.
            $this->deleteAssistant($assistant);
            throw $e;
        }
    }



    public function addMessageToThread(AiThreadMessage $message)
    {
        if ($message->thread && $message->thread->id) {
            try {
                $response = Http::withToken(config('services.chat-gpt.key'))->withHeader('OpenAI-Beta', 'assistants=v2')
                    ->post('https://api.openai.com/v1/threads/' . $message->thread->thread_id . '/messages', [
                        'role' => 'user',
                        'content' => $message->message,
                    ]);

                if ($response->ok()) {
                    $threadMessage = $response->json();
                    $message->message_id = $threadMessage['id'];

                    if ($message->save()) {
                        return true;
                    }
                }

                return false;
            } catch (\Exception $e) {
                return false;
            }
        }
    }

    public function runner(AiThreadMessage $message)
    {
        if ($message->thread && $message->thread->assistant->assistant_id && $message->thread->thread_id) {
            try {
                $response = Http::withToken(config('services.chat-gpt.key'))->withHeader('OpenAI-Beta', 'assistants=v2')
                    ->post('https://api.openai.com/v1/threads/' . $message->thread->thread_id . '/runs', [
                        'assistant_id' => $message->thread->assistant->assistant_id,
                    ]);

                if ($response->ok()) {
                    $runner = $response->json();
                    $message->runner_id = $runner['id'];
                    if ($message->save()) {
                        return true;
                    }
                }
                return false;
            } catch (\Exception $e) {
                throw $e;
                return false;
            }
        }
    }

    public function getRunner(AiThreadMessage $message)
    {
        if ($message->thread && $message->runner_id) {
            try {
                $response = Http::withToken(config('services.chat-gpt.key'))->withHeader('OpenAI-Beta', 'assistants=v2')
                    ->post('https://api.openai.com/v1/threads/' . $message->thread->thread_id . '/runs/' . $message->runner_id, []);

                if ($response->ok()) {
                    return $response->json();
                }
                $data = $response->json();
                if (($data["status"] ?? null) == "failed") {
                    return false;
                }
                return null;
            } catch (\Exception $e) {
                throw $e;
            }
        }
    }

    public function fetchMessagesAndStoreInDb(AiThreadMessage $message, array $runner)
    {
        if (($runner['status'] ?? null) == 'completed') {
            if ($message->thread && $message->thread->thread_id) {
                try {
                    $response = Http::withToken(config('services.chat-gpt.key'))->withHeader('OpenAI-Beta', 'assistants=v2')
                        ->get('https://api.openai.com/v1/threads/' . $message->thread->thread_id . '/messages?order=desc&limit=1');

                    if ($response->ok()) {
                        return $this->storeInDb($message, $response->json()['data'][0]);
                    }

                    return null;
                } catch (\Exception $e) {
                    throw $e;
                    return null;
                }
            }
        } else {
            if (($runner['status'] ?? null) == 'in_progress') {
                FetchRunnerResultJob::dispatch($message);
            }else{
                //Here mark the Message as failed or un processable.
                $message->should_process_prompt = false;
                $message->save();
            }
        }
    }

    public function storeInDb(AiThreadMessage $message, array $threadMessage)
    {
        $aiThreadMessageRepo = new AiThreadMessageRepository;
        return $aiThreadMessageRepo->create($message->thread, $threadMessage['content'][0]['text']['value'], [
            'prompt_type' => AiThreadMessage::PROMPT_TYPE_AI,
            'should_process_prompt' => false,
            'message_id' => $threadMessage['id'],
            'runner_id' => $threadMessage['run_id'],
            'user_id' => $message->user_id,
        ]);
    }
}
