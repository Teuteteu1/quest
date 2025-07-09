<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Link;
use App\Models\Question;
use App\Models\User;

class Questionnaire extends Model

{
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function allowedUsers(){
        return $this->belongsToMany(User::class);
    }

    public function questions(){
        return $this->belongsToMany(Question::class);
    }

    public function links(){
        return $this->hasMany(Link::class);
    }
}
