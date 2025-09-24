<?php
namespace App\Services\AI;

use App\Models\AiThread;



class AiMessageComposer{
    static function composeMessage(AiThread $thread, $message){
        //Detect the mode of chat
        return <<<EOT
                [MODE: {$thread->mode}]
                [ROLE: {$thread->thread_type}]

                {$message}
                EOT;
    }
}
