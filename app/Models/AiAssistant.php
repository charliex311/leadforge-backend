<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AiAssistant extends Model
{
    use HasUuid, HasTenant;

    protected $casts = [
        'tools' => 'array',
    ];


    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            self::setAdminTenant($model);
        });
    }

    public function assistable(): MorphTo
    {
        return $this->morphTo();
    }

    public function threads()
    {
        return $this->hasMany(AiThread::class, 'assistant_id', 'id');
    }

    public function middlewareThread(){
        return $this->hasOne(AiThread::class, 'assistant_id', 'id')->where('thread_type', AiThread::THREAD_TYPE_MIDDLEWARE);
    }
}
