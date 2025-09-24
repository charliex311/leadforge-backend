<?php

namespace App\Models;

use App\Traits\HasTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class AiThreadMessage extends Model
{
    use HasUuid, HasTenant;

    public const PROMPT_TYPE_USER = 'USER';

    public const PROMPT_TYPE_AI = 'AI';
    public const PROMPT_TYPE_SYSTEM_OUTBOUND = 'SYSTEM_OUTBOUND';
    public const PROMPT_TYPE_SYSTEM_INBOUND = 'SYSTEM_INBOUND';

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            self::setUserTenant($model);
            self::setAdminTenant($model);
        });
    }

    public function thread()
    {
        return $this->hasOne(AiThread::class, 'id', 'ai_thread_id');
    }
}
