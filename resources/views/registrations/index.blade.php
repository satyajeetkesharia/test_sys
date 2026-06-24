<h2>
Registrations for {{ $event->event_name }}
</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Checked In</th>
    <th>Checked Out</th>
    <th>Actions</th>
</tr>

@foreach($registrations as $registration)

<tr>

<td>{{ $registration->participant->name }}</td>

<td>{{ $registration->participant->email }}</td>

<td>{{ $registration->participant->phone }}</td>

<td>
    {{ $registration->checked_in ? 'Yes' : 'No' }}
</td>

<td>
    {{ $registration->checked_out ? 'Yes' : 'No' }}
</td>

<td>
    @if(!$registration->checked_in)
        <a href="{{ route('registration.checkin',$registration->id) }}">
            Check In
        </a>
    @else
        Checked In
    @endif

    |

    @if(!$registration->checked_out)
        <a href="{{ route('registration.checkout',$registration->id) }}">
            Check Out
        </a>
    @else
        Checked Out
    @endif
</td>

</tr>

@endforeach

</table>

<br>

<a href="{{ route('events.index') }}">
    Back to Events
</a>