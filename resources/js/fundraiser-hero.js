// heroAnimations.js

// Floating animation (could use a JS library or just be CSS)
document.addEventListener("DOMContentLoaded", function () {
    const floatElements = document.querySelectorAll('.animate-float');
    floatElements.forEach(el => {
        el.style.animation = 'float 8s ease-in-out infinite';
    });
});
