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
<h1>Welcome to CashDash.</h1>
<div id="loginBar">
    <div id="loginContent">
        <img id="logo" src="/images/cashdash.svg" alt="logo">
        <div id="loginTitle">Log In</div>
        <div id="loginFields">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <label for="email">E-mail</label>
                <input type="text" placeholder="E-mail" size="30" id="email" oninvalid="this.setCustomValidity('Please Enter Your E-mail')" required>
                <label for="password">Password</label>
                <input type="password" placeholder="Password" size="30" id="password" oninvalid="this.setCustomValidity('Please Enter Your Password')" required>
                <button type="submit" class="SubmitButton">Log In</button>
            </form>
        </div>
        <a id="createLink" href="{{ route('register') }}">
            Create an account
        </a>
    </div>
</div>
</body>
</html>
