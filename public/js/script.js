document.addEventListener("DOMContentLoaded", function() {
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.style.backgroundColor = '#141414';
        } else {
            navbar.style.backgroundColor = 'transparent';
        }
    });
});