<form method="POST" action="/add">
    @csrf
    <input type="text" name="title" required>
    <button>Add Task</button>
</form>

<ul>
@foreach($tasks as $task)
  <li>
    {{ $task->title }}
    <a href="/delete/{{ $task->id }}">❌</a>
  </li>
@endforeach
</ul>
