// Auto-hide flash messages after a few seconds.
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-flash]').forEach(function (flash) {
        setTimeout(function () {
            flash.style.transition = 'opacity 300ms ease';
            flash.style.opacity = '0';
            setTimeout(function () {
                flash.remove();
            }, 320);
        }, 5000);

        var close = flash.querySelector('[data-flash-close]');
        if (close) {
            close.addEventListener('click', function () {
                flash.remove();
            });
        }
    });
});
