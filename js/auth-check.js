document.addEventListener('DOMContentLoaded', async () => {
    const navLinks = document.getElementById('navLinks');
    if (!navLinks) return;

    try {
        // Ask the PHP backend if the user is logged in
        const response = await fetch('https://harsh-kumar-mishra.infinityfreeapp.com/api/auth.php?action=check_session', {
            credentials: 'include' // Crucial for sending the session cookie
        });
        
        const result = await response.json();

        // Find the existing "Book Appointment" button to keep it in the menu
        const bookBtn = navLinks.querySelector('.btn-small');
        const bookBtnHtml = bookBtn ? bookBtn.outerHTML : '';

        if (result.status === 'success') {
            const userName = result.user.name.split(' ')[0]; // Get first name
            const role = result.user.role;

            // Build the new navigation links for logged-in users
            let newLinks = `
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About us</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="contact.html">Contact us</a></li>
            `;

            if (role === 'doctor') {
                newLinks += `<li><a href="https://harsh-kumar-mishra.infinityfreeapp.com/appointmentsCheck.php">Dashboard</a></li>`;
            } else {
                newLinks += `<li><a href="#appointment" class="btn btn-small">Book appointment</a></li>`;
            }

            newLinks += `
                <li><a href="profile.html">Hi, ${userName}</a></li>
                <li><a href="#" onclick="logoutUser()" style="color: #c0392b;">Logout</a></li>
            `;

            navLinks.innerHTML = newLinks;

        } else {
            // User is NOT logged in. Show Login/Signup
            navLinks.innerHTML = `
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About us</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="contact.html">Contact us</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="signup.html" class="btn btn-small">Signup</a></li>
            `;
        }
    } catch (error) {
        console.error("Auth check failed:", error);
    }
});

// Logout function
async function logoutUser() {
    await fetch('https://harsh-kumar-mishra.infinityfreeapp.com/api/auth.php?action=logout', {
        credentials: 'include'
    });
    window.location.href = 'index.html';
}