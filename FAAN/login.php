<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAAN Staff Portal - Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card animate-fade-in-up">
            <div class="auth-header">
                <div class="auth-logo">
                    <svg class="plane-icon animate-float" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>
                    </svg>
                </div>
                <h1 class="auth-title">Welcome Back</h1>
                <p class="auth-subtitle">Sign in to your FAAN staff account</p>
            </div>

            <form class="auth-form" id="loginForm" action="#"method ="POST">
                <div class="form-group">
                    <input type="email" class="form-input" id="email" name = "email"placeholder=" " required >
                    <label class="form-label" for="email">Email Address</label>
                </div>

                <div class="form-group">
                    <input type="password" class="form-input" id="password"name ="password" placeholder=" " required>
                    <label class="form-label" for="password">Password</label>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" id="remember">
                        <span class="checkbox-text">Remember me</span>
                    </label>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn-primary" id="loginBtn">
                    <span class="btn-text">Sign In</span>
                    <div class="loading-spinner" id="loginSpinner" style="display: none;"></div>
                </button>
            </form>

            <div class="auth-footer">
                <p class="auth-footer-text">
                    Don't have an account? 
                    <a href="register.html" class="auth-link">Register here</a>
                </p>
            </div>
        </div>
    </div>
<?php
include("php/loginController.php");
?>
   
</body>
</html>
