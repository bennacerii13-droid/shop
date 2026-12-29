<a href="{{ route('task.index') }}">Back to Tasks</a>
<h1>{{ $task->title }}</h1>
<p>Done: {{ $task->done ? 'Yes' : 'No' }}</p>
<a href="{{ route('task.edit', $task) }}">Edit</a>
