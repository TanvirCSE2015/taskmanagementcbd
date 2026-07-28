<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $fillable = ['position_name', 'description', 'department_id'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
