<form action="{{ route('events.store') }}" method="POST">
    @csrf

    <input type="text" name="event_name" placeholder="Event Name">

    <input type="date" name="event_date">
     <input type="hidden" name="survey_id" value="{{ rand(1, 1000) }}">
    <select name="event_type">
        <option value="Online">Online</option>
        <option value="Offline">Offline</option>
    </select>

    <button type="submit">
        Save Event
    </button>
</form>