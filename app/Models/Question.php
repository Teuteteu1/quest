<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Alternative;
use App\Models\Category;
use App\Models\Link;

class Question extends Model
{
    public function alternatives(){
        return $this->hasMany(Alternative::class);
    }

    public function categories(){
        return $this->belongsToMany(Category::class);
    }

    public function links(){
        return $this->belongsToMany(Link::class);
    }
}
