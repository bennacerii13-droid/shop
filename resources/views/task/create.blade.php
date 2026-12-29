<a href="{{ route('task.index') }}">Back to Tasks</a>
<form method="POST" action="{{ route('task.store') }}">
    @csrf
    <input name="title" value="{{ old('title') }}">
    @error('title')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    <button type="submit" style="color: green;">Save</button>
</form>