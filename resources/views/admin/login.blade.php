<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .card {
            width: 350px;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0 15px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 11px;
            background: #263b5e;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error { color: red; }
    </style>
</head>

<body>

<div class="card">
    <h2>Login Admin</h2>

    @if($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('admin.login.store') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p><a href="{{ route('login') }}">Login Pengguna</a></p>
</div>

</body>
</html>