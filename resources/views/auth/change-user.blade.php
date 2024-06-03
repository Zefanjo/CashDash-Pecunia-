<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form method="POST" action="{{ route('user.update',$user) }}">
    @csrf
    @method('PUT')
    <label for="name">Username:</label>
    <input type="text" name="name" id="name" value="{{ $user->name }}" required>
    <button type="submit">Edit Project</button>
</form>
</body>
</html>
