<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Questionnaire;

class QuestionnaireController extends Controller
{
    public function index(){
        $questionnaires = Questionnaire::all();
        $user = auth()->user();
        return view('welcome', ['questionnaires' => $questionnaires, 'user' => $user]);
    }

    public function create(){
        return view('questionnaire.create');
    }
}
