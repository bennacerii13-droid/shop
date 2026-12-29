<a href="{{ route('task.index') }}">Back to Tasks</a>
<form method="POST" action="{{ route('task.update', $task) }}">
    @csrf
    @method('PUT')
    <input name="title" value="{{ old('title', $task->title) }}">
    @error('title')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    <button type="submit">Save</button>
</form>
