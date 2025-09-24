<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasTenant;
use App\Traits\HasAddress;
use App\Models\Scopes\AdminScope;
use App\Traits\HasAiAssistant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;

#[ScopedBy(AdminScope::class)]
class Company extends Model
{
    use HasAddress, HasUuid, HasTenant, HasAiAssistant;

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($company) {
            self::setAdminTenant($company);
            self::setUserTenant($company);
        });
    }
}
