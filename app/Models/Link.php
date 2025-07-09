<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Questionnaire;
use App\Models\Category;
use App\Models\Question;

class Link extends Model
{
    public function questionnaire(){
        return $this->belongsTo(Questionnaire::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function questions(){
        return $this->belongsToMany(Question::class);
    }
}
