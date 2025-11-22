<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = ['user_id', 'bio', 'phone', 'address'];

     // Relation: Profile belongs to User
    public function user(){
        return $this->belongsTo(User::class);
    }
}
