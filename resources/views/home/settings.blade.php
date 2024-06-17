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
    <div id="topBar">
        <a class="buttonLinks" href="/home"><img id="logo" src="/images/cashdash.svg" alt="logo"></a>
        <div id="flex">
            <a class="buttonLinks" href="/settings">
                <div class="activebuttons">
                    Settings
                </div>
            </a>
            <a class="buttonLinks" href="/transactions">
                <div class="buttons">
                    Transactions
                </div>
            </a>
            <h2 id="homeplaceholdertext"><a class="buttonLinks" href="/home">Home</a></h2>
            <a class="buttonLinks" href="/expenses">
                <div class="buttons">
                    Expenses
                </div>
            </a>
            <a class="buttonLinks" href="/">
                <div class="buttons">
                    Log Out
                </div>
            </a>
        </div>
    </div>
    <div id="homeText">
        Settings
    </div>
</div>
<div id="settings">
    <div>Night/Day Mode
        <label for="colorToggle" class="switch">
            <input type="checkbox" id="colorToggle">
            <span class="slider round"></span>
        </label>
    </div>
    <a id="changeName" href="/change-user">Change Username</a>
    <form method="POST" action="{{ route('user.destroy', auth()->user()) }}">
        @csrf
        @method('DELETE')
        <button id="deleteAccount" type="submit" ONCLICK="myFunction()">Delete User</button>
        <input type="checkbox" required>
    </form>
</div>
</body>
</html>
