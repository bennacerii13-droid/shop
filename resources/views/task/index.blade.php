<h1>Tasks</h1>
<a href="{{ route('task.create') }}">Create Task</a>

<table border="1">
    <tr>
        <th>Id</th>
        <th>Title</th>
        <th>Done</th>
        <th>Actions</th>
    </tr>
    @foreach ($tasks as $task)
        <tr>
            <td>{{ $task->id }}</td>
            <td>{{ $task->title }}</td>
            <td>{{ $task->done ? 'Yes' : 'No' }}</td>
            <td>
                <a href="{{ route('task.edit', $task) }}">Edit</a>
                <form method="POST" action="{{ route('task.destroy', $task) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="color: red;">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
