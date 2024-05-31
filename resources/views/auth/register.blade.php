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
    <h1 id="margin">Register here</h1>
    <div id="loginBar">
        <div id="loginContent">
            <img id="logo" src="/images/cashdash.svg" alt="logo">
            <div id="loginTitle">Register</div>
            <div id="loginFields">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <label for="name">Username</label>
                    <input type="text" placeholder="Username" size="30" id="name" name="name" required>
                    <label for="email">E-mail</label>
                    <input type="text" placeholder="E-mail" size="30" id="email" name="email" required>
                    <label for="password">Password</label>
                    <input type="password" placeholder="Password" size="30" id="password" name="password" required>
                    <label for="password">Repeat Password</label>
                    <input type="password" placeholder="Repeat Password" size="30" id="password" name="password_confirmation" required>
                    <button type="submit" class="submit">Create account</button>
                    @foreach($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
