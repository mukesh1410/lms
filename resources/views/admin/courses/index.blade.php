<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>
    <h1>All Courses</h1>

    @if($courses->count())
        <ul>
            @foreach($courses as $course)
                <li>{{ $course->title }} ({{ $course->enrollments_count }} enrollments)</li>
            @endforeach
        </ul>
    @else
        <p>No courses found.</p>
    @endif
</body>
</html>
