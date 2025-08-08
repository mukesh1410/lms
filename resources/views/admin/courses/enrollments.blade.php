<h2>{{ $course->name }} — Enrolled Students</h2>
<p>Total: {{ $course->students->count() }} / {{ $course->max_seats }}</p>
<ul>
  @foreach($course->students as $s)
    <li>{{ $s->name }} ({{ $s->email }})</li>
  @endforeach
</ul>
