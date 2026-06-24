<h2>

Questions for

{{ $survey->survey_name }}

</h2>

<form method="POST">

@csrf

<input
    type="text"
    name="question"
    placeholder="Question">

<select name="question_type">

<option value="mcq">
MCQ
</option>

<option value="text">
Text
</option>

</select>

<button>
Add Question
</button>

</form>

<hr>

@foreach($questions as $question)

<p>

{{ $question->question }}

({{ $question->question_type }})

</p>

@endforeach