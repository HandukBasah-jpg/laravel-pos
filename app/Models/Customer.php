<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'phone', 'email', 'address', 'notes', 'is_active'])]
class Customer extends Model
{
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
