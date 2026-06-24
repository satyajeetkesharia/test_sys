<h2>Create Survey</h2>

<form method="POST"
      action="{{ route('surveys.store') }}">

@csrf

<input
    type="text"
    name="survey_name"
    placeholder="Survey Name">

<button type="submit">
Save Survey
</button>

</form>