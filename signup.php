<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - DaantSeva</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Assuming you have a main CSS -->
    <style>
        /* Simple styling for auth forms */
        .auth-container { max-width: 400px; margin: 5rem auto; padding: 2rem; background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); font-family: 'Inter', sans-serif; }
        .auth-container h2 { color: #0b4d5c; margin-bottom: 1.5rem; text-align: center; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500; }
        .form-group input, .form-group select { width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 8px; }
        .btn-submit { width: 100%; padding: 0.8rem; background: #0b4d5c; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 1rem; margin-top: 1rem;}
        .btn-submit:hover { background: #1d6e7e; }
        .message { text-align: center; margin-bottom: 1rem; font-size: 0.9rem; color: red; }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Create an Account</h2>
    
    <?php if(isset($_GET['error'])): ?>
        <p class="message"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <!-- The form sends data to our backend router -->
    <form action="api/auth.php?action=signup" method="POST">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required placeholder="John Doe">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required placeholder="john@example.com">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="role">I am a...</label>
            <select id="role" name="role" required>
                <option value="patient">Patient</option>
                <option value="doctor">Doctor</option>
            </select>
        </div>
        <button type="submit" class="btn-submit">Sign Up</button>
    </form>
    
    <p style="text-align: center; margin-top: 1rem; font-size: 0.9rem;">
        Already have an account? <a href="login.php" style="color: #0b4d5c;">Login here</a>
    </p>
</div>

</body>
</html>