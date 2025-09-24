<?php

namespace App\Models;

use App\Traits\HasTenant;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class AiAssistantTrainingContext extends Model
{
    use HasUuid, HasTenant;

    protected $fillable = [
        'assistant_id',
        'context'
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            self::setAdminTenant($model);
        });
    }
}
