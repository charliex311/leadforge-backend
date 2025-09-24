<?php
namespace App\Repositories\AiAssistant;

use App\Models\AiAssistant;
use App\Models\AiThread;
use App\Models\Company;

class AiAssistantThreadRepository{
    function create(AiAssistant $assistant, array $data) {
        $thread = new AiThread;
        $thread->assistant_id = $assistant->id;
        $thread->thread_id = $data['id'];
        $thread->name = $data['name'] ?? null;
        $thread->thread_type = $data['thread_type'] ?? null;

        return $thread->save() ? $thread : null;
    }

    function createMiddlewareThread(AiAssistant $assistant, array $data) {
        return $this->create($assistant, [ ...$data, 'thread_type' => AiThread::THREAD_TYPE_MIDDLEWARE]);
    }
}
