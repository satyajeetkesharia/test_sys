<h2>Event Registration</h2>

<p>
Event:
{{ $event->event_name }}
</p>

<form method="POST">

@csrf

<input
    type="text"
    name="name"
    placeholder="Name"
    required>

<br><br>

<input
    type="email"
    name="email"
    placeholder="Email"
    required>

<br><br>

<input
    type="text"
    name="phone"
    placeholder="Phone"
    required>

<br><br>

<button type="submit">
Register
</button>

</form>