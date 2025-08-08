@foreach($courses as $course)
  <div>
    <h3>{{ $course->name }}</h3>
    <p>{{ $course->description }}</p>
    <p>Remaining seats: {{ max(0, $course->max_seats - $course->enrollments_count) }}</p>

    @php
      $enrolled = auth()->check() && auth()->user()->courses()->where('course_id', $course->id)->exists();
      $full = $course->enrollments_count >= $course->max_seats;
    @endphp

    @if($enrolled)
      <button disabled>Already Enrolled</button>
    @elseif($full)
      <button disabled>No seats available</button>
    @else
      <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
        @csrf
        <button type="submit">Enroll</button>
      </form>
    @endif
  </div>
@endforeach
