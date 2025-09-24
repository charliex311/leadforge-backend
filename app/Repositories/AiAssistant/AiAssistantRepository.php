<?php
namespace App\Repositories\AiAssistant;

use App\Models\AiAssistant;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class AiAssistantRepository{
    function create(Model $assistable, array $assistantData) {
        // Create the assistant here
        $assistant = new AiAssistant;
        $assistant->assistable_id = $assistable->id;
        $assistant->assistable_type = $assistable::class;
        $assistant->assistant_id = $assistantData['id'];
        $assistant->name = $assistantData['name'];
        $assistant->description = $assistantData['description'] ?? null;
        $assistant->model = $assistantData['model'] ?? null;
        $assistant->tools = $assistantData['tools'] ?? null;
        $assistant->instructions = $assistantData['instructions'] ?? null;
        $assistant->top_p = $assistantData['top_p'] ?? 1.0;
        $assistant->temperature = $assistantData['temperature'] ?? 1.0;
        $assistant->response_format = $assistantData['response_format'] ?? 'auto';
        $assistant->save();

        return $assistant;
    }
}
