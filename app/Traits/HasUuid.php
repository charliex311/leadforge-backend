<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

trait HasUuid
{
    use HasUuids;

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    function findByUuid($uuid)
    {
        return $this->where('uuid', $uuid)->first();
    }

    function findByUuidOrFail($uuid)
    {
        return $this->where('uuid', $uuid)->firstOrFail();
    }
}
