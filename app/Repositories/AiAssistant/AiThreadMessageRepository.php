<?php
namespace App\Repositories\AiAssistant;

use App\Models\AiThread;
use App\Models\AiThreadMessage;

class AiThreadMessageRepository{
    static function create(AiThread $thread, string $context, array $options = []) {
        $message = new AiThreadMessage;
        $message->ai_thread_id = $thread->id;
        $message->message = $context;
        $message->prompt_type = $options['prompt_type'] ?? AiThreadMessage::PROMPT_TYPE_USER;
        $message->should_process_prompt = $options['should_process_prompt'] ?? false;
        $message->message_id = $options['message_id'] ?? null;
        $message->runner_id = $options['runner_id'] ?? null;

        return $message->save() ? $message : null;
    }

    public static function findByUuid(string $uuid) : ?AiThreadMessage {
        return AiThreadMessage::where('uuid', $uuid)->first();
    }

    public static function getAiReply(AiThreadMessage $message){
        if($message && $message->thread){
            return $message->thread->messages()->where('prompt_type', AiThreadMessage::PROMPT_TYPE_AI)->where('id', ">", $message->id)->latest()->first();
        }
    }
}
