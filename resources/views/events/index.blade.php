<!DOCTYPE html>
<html>
<head>
    <title>Events List</title>
</head>
<body>

<h1>Events List</h1>

<!-- <a href="/events/create">Create Event</a> -->
<a href="{{ url('events/create') }}">Create Event</a> 



<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Event Name</th>
        <th>Event Date</th>
        <th>Event Type</th>
        <th>Survey ID</th>
         <th>Registrations</th>
         <th>Action</th>
    </tr>

    @foreach($events as $event)
    <tr>
        <td>{{ $event->id }}</td>
        <td>{{ $event->event_name }}</td>
        <td>{{ $event->event_date }}</td>
        <td>{{ $event->event_type }}</td>
        <td>{{ $event->survey_id }}</td>

        <td>
            <a href="{{ route('events.registrations', $event->id) }}">
                {{ $event->registrations_count }}
            </a>
        </td>
        <td>
        <a href="{{ url('/events/'.$event->id.'/register') }}">
            Register Now
        </a>
    </td>
    </tr>
    @endforeach

</table>

</body>
</html>