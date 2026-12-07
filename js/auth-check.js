// js/auth-check.js
document.addEventListener('DOMContentLoaded', async () => {
    const API_BASE_URL = "https://harsh-kumar-mishra.infinityfreeapp.com/api";
    const navLinks = document.getElementById('navLinks'); // Ensure your <ul> has id="navLinks"
    
    // Find the current "Book appointment" button to insert login before it
    const loginLi = document.createElement('li');
    loginLi.id = "nav-auth-item";

    try {
        const response = await fetch(`${API_BASE_URL}/auth.php?action=check_session`, {
            credentials: 'include' // Crucial
        });
        const data = await response.json();

        if (data.status === 'success') {
            // User IS logged in
            loginLi.innerHTML = `
                <a href="profile.html" style="font-weight: 600; color: var(--primary);">Hi, ${data.user.name.split(' ')[0]}</a>
                <a href="#" onclick="logout()" style="color: #e74c3c; margin-left: 10px;">Logout</a>
            `;
        } else {
            // User is NOT logged in
            loginLi.innerHTML = `<a href="login.html">Login / Sign Up</a>`;
        }
        
        // Insert before the "Book appointment" button
        const bookBtn = navLinks.querySelector('.btn-small');
        navLinks.insertBefore(loginLi, bookBtn.parentNode);

    } catch (error) {
        console.error("Auth check failed", error);
        loginLi.innerHTML = `<a href="login.html">Login / Sign Up</a>`;
        const bookBtn = navLinks.querySelector('.btn-small');
        navLinks.insertBefore(loginLi, bookBtn.parentNode);
    }
});

// Logout function accessible globally
window.logout = async function() {
    const API_BASE_URL = "https://harsh-kumar-mishra.infinityfreeapp.com/api";
    await fetch(`${API_BASE_URL}/auth.php?action=logout`, { credentials: 'include' });
    window.location.href = 'index.html';
}