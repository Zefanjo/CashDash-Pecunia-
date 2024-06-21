const checkbox = document.getElementById('colorToggle');
document.addEventListener('DOMContentLoaded', (event) => {
    checkbox.addEventListener('change', function() {
        if (this.checked) {
            document.body.classList.add('alt-background');
            localStorage.setItem('colorToggle', true);
        } else {
            document.body.classList.remove('alt-background');
            localStorage.setItem('colorToggle', false);
        }
    });
});

document.addEventListener('DOMContentLoaded', (event) => {
    checkbox.addEventListener('change', function() {
        if (this.checked) {
                topBar.classList.add('alt-background');
            localStorage.setItem('colorToggle', true);
        } else {
                topBar.classList.remove('alt-background');
            localStorage.setItem('colorToggle', false);
        }
    });
});

document.addEventListener('DOMContentLoaded', (event) => {
    checkbox.addEventListener('change', function() {
        if (this.checked) {
            transactionsDisplay.classList.add('alt-background');
            localStorage.setItem('colorToggle', true);
        } else {
            transactionsDisplay.classList.remove('alt-background');
            localStorage.setItem('colorToggle', false);
        }
    });
});

if(localStorage.getItem('colorToggle') === 'true'){
    document.body.classList.add('alt-background');
    const topBar = document.getElementById('topBar')
    if (topBar !== null)
    topBar.classList.add('alt-background');
    const loginContent = document.getElementById('loginContent')
    if (loginContent !== null)
    loginContent.classList.add('alt-background');
    const transactionsDisplay = document.getElementById('transactionsDisplay')
    if(transactionsDisplay !== null)
        transactionsDisplay.classList.add('alt-background');
    checkbox.checked = true;
}
