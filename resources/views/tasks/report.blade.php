<h2>Tasks Report</h2>
<table border="1" cellspacing="0" cellpadding="5" width="100%">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Status</th>
    </tr>
    @foreach($tasks as $task)
        <tr>
            <td>{{ $task->id }}</td>
            <td>{{ $task->title }}</td>
            <td>{{ $task->completed ? 'Completed' : 'Pending' }}</td>
        </tr>
    @endforeach
</table>
