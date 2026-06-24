<h2>Survey List</h2>

<a href="{{ route('surveys.create') }}">
Create Survey
</a>

<table border="1">

<tr>
    <th>ID</th>
    <th>Survey Name</th>
    <th>Questions</th>
</tr>

@foreach($surveys as $survey)

<tr>
    <td>{{ $survey->id }}</td>

    <td>{{ $survey->survey_name }}</td>

    <td>
        <a href="{{ url('surveys/'.$survey->id.'/questions') }}">
            Manage Questions
        </a>
    </td>
</tr>

@endforeach

</table>