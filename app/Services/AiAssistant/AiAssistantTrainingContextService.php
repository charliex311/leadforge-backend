<?php
namespace App\Services\AiAssistant;

use App\Models\AiAssistant;
use App\Models\AiAssistantTraining;
use App\Repositories\AiAssistant\AiAssistantTrainingContextRepository;

class AiAssistantTrainingContextService{
    public static function createContext(AiAssistant $assistant, $context){
        //Create a training context for the assistant
        return (AiAssistantTrainingContextRepository::create($assistant, $context));
    }
}
