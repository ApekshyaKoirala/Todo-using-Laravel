<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div>
        <h2>Edit Task</h2>
        <form action="/edit-task/{{$task->id}}"  method="POST">
        @csrf
        <input type="text" name="task" value="{{ $task->task }}" placeholder="Enter task">
        <button>Save Changes</button>
     </form>
    </div>
</body>
</html>