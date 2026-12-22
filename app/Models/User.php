<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['user_name', 'email', 'password', 'bio', 'avatar'])]
#[Hidden(['password'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function posts()
    {
        return $this->hasMany(Post::class);    
        
    }

    public function following()
    {
           return $this->belongsToMany(
        User::class,
        'follows',
        'follower_id',
        'following_id',
        )->withPivot('followed_at');
    }

    public function followers()
    {
          return $this->belongsToMany(
        User::class,
         'follows',
         'following_id',
         'follower_id',
         )->withPivot('followed_at');

    }

    
}
