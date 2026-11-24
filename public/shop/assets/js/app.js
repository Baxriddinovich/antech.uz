document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input[name="qty"]').forEach(function (input) {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
    });
});
