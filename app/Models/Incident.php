<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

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

    protected function getTitleShort(): Attribute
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
}
