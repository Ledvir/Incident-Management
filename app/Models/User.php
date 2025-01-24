<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use SoftDeletes;
    
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }

    public function canTake(Incident $incident)
    {
        return ProjectUser::where('user_id', $this->id)->where('level_id', $incident->level_id)->first();
    }

    // Accessors
    protected function avatarPath(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->isClient) {
                    return '/images/client.png';
                }
                return '/images/support.png';
            },
        );
    }

    public function listOfProjects(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->role == 1) {
                    return $this->projects;
                }

                return Project::all();
            },
        );
    }

    protected function isAdmin(): Attribute
    {        
        return Attribute::make(
            get: fn () => $this->role == 0,
        );        
    }

    protected function isSupport(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->role == 1,
        );
    }

    protected function isClient(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->role == 2,
        );
    }
}
