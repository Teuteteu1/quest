<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Question;
use App\Models\Link;

class Category extends Model
{
    public function parent(){
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(){
        return $this->hasMany(Category::class, 'parent_id');
    }
    
    public function questions(){
        return $this->belongsToMany(Question::class);
    }

    public function links(){
        return $this->hasMany(Link::class);
    }
}
