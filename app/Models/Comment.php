<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['user_id', 'post_id', 'content'];

    // Relation: Comment belongs to User
    public function user(){
        return $this->belongsTo(User::class);
    }

    // Relation: Comment belongs to Post
    public function post(){
        return $this->belongsTo(Post::class);
    }

}
