document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('sc-settings-form');
    if (!form) return;

    let formChanged = false;
    form.addEventListener('change', () => formChanged = true);
    form.addEventListener('submit', () => formChanged = false);

    window.addEventListener('beforeunload', function (e) {
        if (formChanged) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
    
});