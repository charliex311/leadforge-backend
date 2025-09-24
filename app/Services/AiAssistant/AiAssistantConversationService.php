<?php
namespace App\Services\AiAssistant;

use App\Jobs\FetchRunnerResultJob;
use App\Models\AiThreadMessage;
use App\Services\AI\ChatGptService;
use App\Services\AI\AiMessageComposer;
use App\Repositories\Company\CompanyRepository;
use App\Repositories\AiAssistant\AiThreadMessageRepository;


class AiAssistantConversationService{
    function sendMessage($company_id, $message) {
        //Fetch the Commpany resource
        $company = (new CompanyRepository)->findByUuid($company_id);

        if($company){
            $assistant = AiAssistantService::syncAssistantWihtAssistable($company);
            $middlewareThread = AiAssistantService::syncMiddlewareThread($assistant);

            //Create the thread message in system
            $threadMessage = AiThreadMessageRepository::create($middlewareThread, AiMessageComposer::composeMessage($middlewareThread, $message));

            //Send the mesasge here to thread
            $chatGptService = new ChatGptService;
            $response = $chatGptService->addMessageToThread($threadMessage, $message);

            //Check for the runner if available right away. Otherwise add the thread to queue for background processing.
            if($chatGptService->runner($threadMessage)){
                //Add the queue job here for the background processing
                FetchRunnerResultJob::dispatch($threadMessage);
            }


            return $response ? $threadMessage : null;
        }
    }

    function checkConversationStatus($company_id, $message_id) {
        //Fetch the Commpany resource
        $company = (new CompanyRepository)->findByUuid($company_id);

        if($company){
            $middlewareThread = CompanyRepository::getMiddlewareThread($company);

            //Fetch the last message in the thread
            $lastMessage = AiThreadMessageRepository::findByUuid($message_id);
            //Here the get the next message of the thread
            $replyMessage = AiThreadMessageRepository::getAiReply($lastMessage);

            if($replyMessage && $replyMessage->prompt_type == AiThreadMessage::PROMPT_TYPE_AI && $lastMessage->id < $replyMessage->id){
                return $replyMessage;
            }
        }

        return null;
    }
}
