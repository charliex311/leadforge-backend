<?php

namespace App\Models;

use App\Traits\HasTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AiThread extends Model
{
    use HasUuid, HasTenant;

    public const THREAD_TYPE_SYSTEM = 'SYSTEM';
    public const THREAD_TYPE_USER = 'USER';
    public const THREAD_TYPE_MIDDLEWARE = 'MIDDLEWARE';


    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            self::setUserTenant($model);
            self::setAdminTenant($model);
        });
    }

    public function messages()
    {
        return $this->hasMany(AiThreadMessage::class, 'ai_thread_id', 'id')->latest();
    }

    public function createdBy()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    function assistant(): HasOne {
        return $this->hasOne(AiAssistant::class, 'id', 'assistant_id');
    }
}
