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
                <div class="buttons">
                    Settings
                </div>
            </a>
            <a class="buttonLinks" href="/transaction">
                <div class="buttons">
                    Transactions
                </div>
            </a>
            <h2 id="homeplaceholdertext"><a class="buttonLinks" href="/home">Home</a></h2>
            <a class="buttonLinks" href="/expenses">
                <div class="activebuttons">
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
        Expenses
    </div>

    <div class="transactionsDisplay">
    @foreach ($expenses as $expense)

        <form>
            <div class="transaction-list">
                <li>Name: {{ $expense['name'] }}, amount: {{ $expense['amount'] }}, Paid At: {{ $expense['paid_at'] }}

                </li>
            </div>


        </form>
    @endforeach
    </div>
</div>
</body>
</html>
