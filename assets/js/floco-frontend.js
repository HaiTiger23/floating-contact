document.addEventListener('DOMContentLoaded', function () {
    var flocoWrapper = document.querySelector('.floco-wrapper');
    if (!flocoWrapper) return;

    // Only attach click event if mode is 'click'
    if (flocoWrapper.classList.contains('floco-mode-click')) {
        var flocoBtn = flocoWrapper.querySelector('.floco-btn');
        if (flocoBtn) {
            flocoBtn.addEventListener('click', function (e) {
                e.preventDefault();
                flocoWrapper.classList.toggle('open');
            });
        }

        // Close when clicking outside
        document.addEventListener('click', function (e) {
            if (!flocoWrapper.contains(e.target) && flocoWrapper.classList.contains('open')) {
                flocoWrapper.classList.remove('open');
            }
        });
    }
});
