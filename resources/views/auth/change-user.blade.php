<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CashDash</title>
    <link rel="icon" type="image/x-icon" href="/images/cashdash.svg">
    @vite(['resources/css/app.css', 'resources/js/script.js'])
</head>
<body>
<div class="basePage">
    <h1>Change Your Username Here</h1>
    <div id="loginBar">
        <div id="loginContent">
            <img id="logo" src="/images/cashdash.svg" alt="logo">
            <div id="loginTitle">Change User</div>
            <div id="loginFields">
                <form style="margin:20px" action="{{ route('login') }}">
                <button class="submit" type="submit">Return</button>
                </form>
                <form method="POST" action="{{ route('user.update', auth()->user()) }}">
                    @csrf
                    @method('PUT')
                    <label for="name">Username:</label>
                    <input type="text" name="name" id="name" placeholder="Username" required>
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <button class="submit" type="submit">Edit Name</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
