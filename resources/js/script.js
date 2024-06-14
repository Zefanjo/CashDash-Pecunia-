document.addEventListener('DOMContentLoaded', (event) => {
    const checkbox = document.getElementById('colorToggle');

    checkbox.addEventListener('change', function() {
        if (this.checked) {
            document.body.classList.add('alt-background');
        } else {
            document.body.classList.remove('alt-background');
        }
    });
});
