/*===== View COUNT ANIMATION =====*/
document.addEventListener('DOMContentLoaded', function() {
    const viewsElement = document.getElementById('views');
    if (!viewsElement) return;
    const targetValue = parseInt(viewsElement.textContent.trim(), 10);
    const duration = 2000; // Animation duration in milliseconds
    let startValue = 0;
    let startTime = null;

    function animateViews(currentTime) {
        if (!startTime) startTime = currentTime;
        const elapsedTime = currentTime - startTime;
        const progress = Math.min(elapsedTime / duration, 1);
        const currentValue = Math.floor(progress * targetValue);

        viewsElement.textContent = currentValue;

        if (progress < 1) {
            requestAnimationFrame(animateViews);
        }
    }

    requestAnimationFrame(animateViews);
});
