document.getElementById('loginForm').addEventListener('submit', function(event) {
    event.preventDefault();

    // Alihkan ke route '/' yang menampilkan welcome.blade.php
    window.location.href = '/';
});