<?php
namespace App\Services\AiAssistant;

use App\Repositories\AiAssistant\AiAssistantRepository;
use App\Repositories\AiAssistant\AiAssistantThreadRepository;
use App\Services\AI\ChatGptService;
use Illuminate\Database\Eloquent\Model;

class AiAssistantService {
    function initializeAssistantForCompany(Model $company) {
        //Create an assistant for the company

        $chatGptService = new ChatGptService;
        $assistantResponse = $chatGptService->createAssistant($company);

        if($assistantResponse){
            $assistant = (new AiAssistantRepository)->create($company, $assistantResponse);

            if ($assistant) {

                //Create Training context here
                (new AiAssistantTrainingContextService)->createContext($assistant, config('prompts.initial_input'));

                //Create a system thread for handling training and systematic tasks.
                $threadResponse = $chatGptService->createThread($assistant);

                if($threadResponse){
                    $thread = (new AiAssistantThreadRepository)->createMiddlewareThread($assistant, $threadResponse);
                    return $thread;
                }
            }
        }

        return null;
    }

    static function syncAssistantWihtAssistable(Model $assistable) {
        if(!$assistable->aiAssistant){
            $chatGptService = new ChatGptService;
            $assistantResponse = $chatGptService->createAssistant($assistable);

            if ($assistantResponse) {
                $assistant = (new AiAssistantRepository)->create($assistable, $assistantResponse);
                //Create Training context here
                (new AiAssistantTrainingContextService)->createContext($assistant, config('prompts.initial_input'));

                return $assistant;
            }

            return null;
        }

        return $assistable->aiAssistant;
    }

    static function syncMiddlewareThread(Model $assistant) {
        if(!$assistant->middlewareThread){
            $chatGptService = new ChatGptService;

            //Create a middleware thread for handling training and systematic tasks.
            $threadResponse = $chatGptService->createThread($assistant);

            if ($threadResponse) {
                $thread = (new AiAssistantThreadRepository)->createMiddlewareThread($assistant, $threadResponse);
                return $thread;
            }
        }

        return $assistant->middlewareThread;
    }

}
