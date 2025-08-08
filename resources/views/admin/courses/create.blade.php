<form action="{{ route('admin.courses.store') }}" method="POST">
  @csrf
  <input name="name" placeholder="Course Name" required>
  <textarea name="description" placeholder="Description"></textarea>
  <input name="max_seats" type="number" min="1" required>
  <button type="submit">Create</button>
</form>
