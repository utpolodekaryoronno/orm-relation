<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'name',
        'email'
    ];


    // Relation: User has one Profile
    public function profile(){
        return $this->hasOne(Profile::class);
    }

    // Relation: User has one Profile
    public function posts(){
        return $this->hasMany(Post::class);
    }

    // Relation: User has many Comments
    public function comments(){
        return $this->hasMany(Comment::class);
    }
}
