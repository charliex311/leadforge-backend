<?php
namespace App\Repositories\AiAssistant;

use App\Models\AiAssistantTrainingContext;

class AiAssistantTrainingContextRepository{
    public static function create($assistant, $context){
        //Create a training context for the assistant
        $aiAssiatantContext = new AiAssistantTrainingContext;
        $aiAssiatantContext->assistant_id = $assistant->id;
        $aiAssiatantContext->context = $context;

        return $aiAssiatantContext->save();
    }
}
