<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Address extends Model
{
    use HasUuid;

    protected $fillable = [
        'street',
        'house_no',
        'city',
        'post_code',
        'country_id',
        'addressable_id',
        'addressable_type',
    ];


    public function addressable(): MorphTo
    {
        return $this->morphTo();
    }

    function country() : HasOne {
        return $this->hasOne(Country::class, 'id', 'country_id');
    }
}
