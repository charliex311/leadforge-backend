<?php

namespace App\Jobs;

use App\Models\AiThreadMessage;
use App\Services\AI\ChatGptService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class FetchRunnerResultJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private AiThreadMessage $message)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Auth::loginUsingId($this->message->user_id);
        $chatGptService = new ChatGptService;

        if($runner = $chatGptService->getRunner($this->message)){
            $chatGptService->fetchMessagesAndStoreInDb($this->message, $runner);
        }
    }
}
