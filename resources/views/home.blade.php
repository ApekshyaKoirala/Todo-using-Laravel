<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f0f0f0; margin: 0; padding: 0; text-align: center;">

@auth
    <h2>Logged in</h2>
    <h2>Todo</h2>

    <form action="/logout" method="POST" style="margin: 10px 0;">
        @csrf
        <button style="padding: 5px 15px; border-radius: 5px; background-color: red; color: white; border: none;">Logout</button>
    </form>

    
    <a href="/?showForm=1" style="text-decoration: none;">
        <button style="padding: 10px 20px; border-radius: 5px; background-color: blue; color: white; border: none; margin: 10px 0;">Add New Task +</button>
    </a>

  
    @if($showForm)
        <div style="margin: 10px 0;">
            <form action="/index" method="POST">
                @csrf 
                <input type="text" name="task" placeholder="Add new task" required style="padding:5px; border-radius: 5px; border:1px solid #ccc;">
                <button type="submit" style="padding:5px 10px; border-radius: 5px; background-color: green; color: white; border: none;">Add</button>
            </form>
        </div>
    @endif


    <h2>All Tasks</h2>
    @forelse($tasks as $task)
        <div style="margin: 10px auto; width: 50%; background-color: #fff; padding: 10px; border-radius: 5px; text-align: center;">
            <h3>{{ $task->task }}</h3>
            <a href="/edit-task/{{ $task->id }}" style="margin-right: 5px;">Edit</a>
            <form action="/delete-task/{{ $task->id }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    @empty
        <p>No tasks yet</p>
    @endforelse

@else
   
    <div style="margin: 20px auto; width: 300px; text-align: left;">
        <h2>Register</h2>
        <form action="/register" method="POST" style="display:flex; flex-direction:column; gap:10px;">
            @csrf
            <input name="name" type="text" placeholder="Enter your name" required>
            <input name="email" type="email" placeholder="Enter email" required>
            <input name="password" type="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>

        <h2>Login</h2>
        <form action="/login" method="POST" style="display:flex; flex-direction:column; gap:10px;">
            @csrf
            <input name="loginemail" type="email" placeholder="Email" required>
            <input name="loginpassword" type="password" placeholder="Password" required>
            <button type="submit">Log in</button>
        </form>
    </div>
@endauth

</body>
</html>
