<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'start_date',
    ];    

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class);
    }
}
