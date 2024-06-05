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
            <a class="buttonLinks" href="/transactions">
                <div class="activebuttons">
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
        Transactions
    </div>
<form class="addtransaction" method="">
    <p class="addtransaction">New transaction</p>
    <label for="transactionamount">amount:</label>
    <input type="number" placeholder="Amount" id="transactionamount" name="amount" required>
    <label for="transactionname">transaction name:</label>
    <input type="text" placeholder="transaction name" id="transactionname" name="transaction name" required>
    <label for="transactiondate">transaction date:</label>
    <input type="date" placeholder="transaction date" id="transactiondate" name="transaction date" required>
    <input type="button" onclick="alert('Transaction saved')" value="Save transaction">
</form>

</div>
</body>
</html>
