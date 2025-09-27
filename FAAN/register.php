<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FAAN Staff Portal - Register</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body class="auth-body">
    <div class="auth-container">
      <div class="auth-card animate-fade-in-up">
        <div class="auth-header">
          <div class="auth-logo">
            <svg
              class="plane-icon animate-float"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"
              />
            </svg>
          </div>
          <h1 class="auth-title">Join FAAN</h1>
          <p class="auth-subtitle">Create your staff account</p>
        </div>

        <!-- Single unified form -->
        <form class="auth-form" id="registerForm" method="POST">
          <h3 class="step-title">Personal Information</h3>
          <div class="form-group">
            <input
              type="text"
              class="form-input"
              id="firstName"
              name="firstName"
              placeholder=" "
              required
            />
            <label class="form-label" for="firstName">First Name</label>
          </div>

          <div class="form-group">
            <input
              type="text"
              class="form-input"
              id="lastName"
              name="lastName"
              placeholder=" "
              required
            />
            <label class="form-label" for="lastName">Last Name</label>
          </div>

          <div class="form-group">
            <input
              type="email"
              class="form-input"
              id="regEmail"
              name="email"
              placeholder=" "
              required
            />
            <label class="form-label" for="regEmail">Email Address</label>
          </div>

          <h3 class="step-title">Work Information</h3>
          <div class="form-group">
            <input
              type="text"
              class="form-input"
              id="staffId"
              name="staffId"
              placeholder=" "
              required
            />
            <label class="form-label" for="staffId">Staff ID</label>
          </div>

          <div class="form-group">
            <select
              class="form-input"
              id="department"
              name="department"
              required
            >
              <option value="">Select Department</option>
              <option value="operations">Airport Operations</option>
              <option value="security">Security</option>
              <option value="maintenance">Maintenance</option>
              <option value="administration">Administration</option>
              <option value="finance">Finance</option>
              <option value="hr">Human Resources</option>
            </select>
            <label class="form-label" for="department">Department</label>
          </div>

          <div class="form-group">
            <select class="form-input" id="location" name="location" required>
              <option value="">Select Airport</option>
              <option value="lagos">
                Murtala Muhammed International Airport (Lagos)
              </option>
              <option value="abuja">
                Nnamdi Azikiwe International Airport (Abuja)
              </option>
              <option value="kano">
                Mallam Aminu Kano International Airport (Kano)
              </option>
              <option value="portharcourt">
                Port Harcourt International Airport
              </option>
              <option value="enugu">
                Akanu Ibiam International Airport (Enugu)
              </option>
            </select>
            <label class="form-label" for="location">Airport Location</label>
          </div>

          <h3 class="step-title">Security</h3>
          <div class="form-group">
            <input
              type="password"
              class="form-input"
              id="regPassword"
              name="password"
              placeholder=" "
              required
            />
            <label class="form-label" for="regPassword">Password</label>
          </div>

          <div class="form-group">
            <input
              type="password"
              class="form-input"
              id="confirmPassword"
              name="confirmPassword"
              placeholder=" "
              required
            />
            <label class="form-label" for="confirmPassword"
              >Confirm Password</label
            >
          </div>

          <div class="form-group">
            <label class="checkbox-label">
              <input type="checkbox" id="terms" name="terms" required />
              <span class="checkbox-text"
                >I agree to the Terms of Service and Privacy Policy</span
              >
            </label>
          </div>

          <button type="submit" class="btn-primary" id="registerBtn">
            <span class="btn-text">Create Account</span>
            <div
              class="loading-spinner"
              id="registerSpinner"
              style="display: none"
            ></div>
          </button>
        </form>

        <div class="auth-footer">
          <p class="auth-footer-text">
            Already have an account?
            <a href="login.html" class="auth-link">Sign in here</a>
          </p>
        </div>
      </div>
    </div>

  
    <?php
include("php/registerController.php");
?>
</body>
</html>


