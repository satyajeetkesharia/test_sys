<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;

class SurveyQuestionController extends Controller
{
    public function index($surveyId)
    {
        $survey = Survey::findOrFail($surveyId);

        $questions = SurveyQuestion::where(
            'survey_id',
            $surveyId
        )->get();

        return view(
            'questions.index',
            compact('survey','questions')
        );
    }

    public function store(
        Request $request,
        $surveyId
    )
    {
        SurveyQuestion::create([
            'survey_id' => $surveyId,
            'question' => $request->question,
            'question_type' => $request->question_type
        ]);

        return back();
    }
}