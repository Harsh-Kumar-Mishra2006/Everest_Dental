<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - DaantSeva</title>
    <style>
        .auth-container { max-width: 400px; margin: 5rem auto; padding: 2rem; background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); font-family: 'Inter', sans-serif; }
        .auth-container h2 { color: #0b4d5c; margin-bottom: 1.5rem; text-align: center; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500; }
        .form-group input { width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 8px; }
        .btn-submit { width: 100%; padding: 0.8rem; background: #0b4d5c; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 1rem; margin-top: 1rem;}
        .message { text-align: center; margin-bottom: 1rem; font-size: 0.9rem; color: red; }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Welcome Back</h2>
    
    <?php if(isset($_GET['error'])): ?>
        <p class="message"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <form action="api/auth.php?action=login" method="POST">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn-submit">Login</button>
    </form>
    
    <p style="text-align: center; margin-top: 1rem; font-size: 0.9rem;">
        Don't have an account? <a href="signup.php" style="color: #0b4d5c;">Sign up</a>
    </p>
</div>

</body>
</html>