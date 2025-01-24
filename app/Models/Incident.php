<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incident extends Model
{
    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function support(): BelongsTo
    {
        return $this->belongsTo(User::class, 'support_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    // Accessors
    protected function SeverityFull(): Attribute
    {
        return Attribute::make(
            get: function () {
                switch ($this->severity) {
                    case 'M':
                        return 'Minor';
                        break;
                    
                    case 'N':
                        return 'Normal';
                        break;

                    default:
                        return 'High';
                        break;
                }
            },
        );
    }

    protected function titleShort(): Attribute
    {
        return Attribute::make(
            get: fn () => mb_strimwidth($this->title, 0, 20, '...'),
        );
    }

    protected function categoryName(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->category) {
                    return $this->category->name;
                }
                return "General";
            },
        );
    }

    // Support name
    protected function supportName(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->support) {
                    return $this->support->name;
                }
                return "Unassigned";
            },
        );
    }

    protected function state(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->active == 0) {
                    return 'Solved';
                }

                if ($this->support_id) {
                    return 'Assigned';
                }

                return "Pending";
            },
        );
    }
}
