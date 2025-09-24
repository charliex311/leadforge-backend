<?php
namespace App\Traits;

use App\Models\AiAssistant;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasAiAssistant{

    public function aiAssistant(): MorphOne
    {
        return $this->morphOne(AiAssistant::class, 'assistable');
    }
}
