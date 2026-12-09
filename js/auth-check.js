document.addEventListener('DOMContentLoaded', () => {
    const navLinks = document.getElementById('navLinks'); 
    if (!navLinks) return;

    const loginLi = document.createElement('li');
    loginLi.id = "nav-auth-item";

    // Get user info from localStorage
    const token = localStorage.getItem('authToken');
    const userName = localStorage.getItem('userName');
    const userRole = localStorage.getItem('userRole');

    if (token && userName) {
        // User IS logged in
        loginLi.innerHTML = `
            <a href="dashboard.html" style="font-weight: 600; color: var(--primary); margin-right: 15px;">Dashboard</a>
            <a href="#" onclick="logout()" style="color: #e74c3c; font-weight: 600;">Logout</a>
        `;
    } else {
        // User is NOT logged in
        loginLi.innerHTML = `<a href="login.html">Login / Sign Up</a>`;
    }
    
    // Insert before the "Book appointment" button
    const bookBtn = navLinks.querySelector('.btn-small');
    if (bookBtn) {
        navLinks.insertBefore(loginLi, bookBtn.parentNode);
    }
});

// Logout function
window.logout = function() {
    localStorage.removeItem('authToken');
    localStorage.removeItem('userName');
    localStorage.removeItem('userRole');
    window.location.href = 'index.html';
}