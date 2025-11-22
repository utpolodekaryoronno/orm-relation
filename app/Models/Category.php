<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // Relation: Category has many Posts
    public function posts(){
        return $this->hasMany(Post::class);
    }
}
