<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function index()
    {
        $surveys = Survey::latest()->get();

        return view(
            'surveys.index',
            compact('surveys')
        );
    }

    public function create()
    {
        return view('surveys.create');
    }

    public function store(Request $request)
    {
        Survey::create([
            'survey_name' => $request->survey_name
        ]);

        return redirect()
            ->route('surveys.index');
    }
}