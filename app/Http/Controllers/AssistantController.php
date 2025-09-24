<?php

namespace App\Http\Controllers;

use App\Http\ApiResponseBuilder;
use App\Http\Requests\AiAssistantMessageRequest;
use Illuminate\Http\Request;
use App\Services\AiAssistant\AiAssistantService;
use App\Services\AiAssistant\AiAssistantConversationService;

class AssistantController extends Controller
{
    function companyConversation(AiAssistantMessageRequest $request, $company_id) {
        $aiAssistantService = new AiAssistantConversationService;
        $message = $aiAssistantService->sendMessage($company_id, $request->message);

        return $message ?
        ApiResponseBuilder::success($message) :
            ApiResponseBuilder::asError(403)->withMessage("There was a problem while updating the data.")->build();
    }

    function companyConversationStatus(Request $request, $company_id, $message_id) {
        $aiAssisstantService = new AiAssistantConversationService;
        $status = $aiAssisstantService->checkConversationStatus($company_id, $message_id);

        return $status ? ApiResponseBuilder::success($status) : ApiResponseBuilder::asError(204)->withMessage("No response found.")->build();
    }
}
