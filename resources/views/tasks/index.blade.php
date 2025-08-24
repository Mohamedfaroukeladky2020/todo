<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

    <h1 class="mb-4">My To-Do List</h1>
    <a href="{{ route('tasks.report') }}" class="btn btn-secondary mb-3" target="_blank">
        Print Report
    </a>


    <form action="{{ route('tasks.store') }}" method="POST" class="d-flex mb-3">
        @csrf
        <input type="text" name="title" class="form-control me-2" placeholder="Add new task">
        <button class="btn btn-primary">Add</button>
    </form>

    <ul class="list-group">
        @foreach($tasks as $task)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf @method('PUT')
                    <button class="btn btn-sm {{ $task->completed ? 'btn-success' : 'btn-outline-success' }}">
                        {{ $task->completed ? 'Done' : 'Mark as Done' }}
                    </button>
                </form>

                <span class="{{ $task->completed ? 'text-decoration-line-through' : '' }}">
                    {{ $task->title }}
                </span>

                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>

</body>
</html>
