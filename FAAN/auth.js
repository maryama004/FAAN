let currentStep = 1;

document.addEventListener("DOMContentLoaded", () => {
  // Login form handler
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", handleLogin);
  }

  // Register form handler
  const registerForm3 = document.getElementById("registerForm3");
  if (registerForm3) {
    registerForm3.addEventListener("submit", handleRegister);
  }

  // Add floating labels animation
  const formInputs = document.querySelectorAll(".form-input");
  formInputs.forEach((input) => {
    input.addEventListener("focus", function () {
      this.parentElement.classList.add("focused");
    });

    input.addEventListener("blur", function () {
      if (!this.value) {
        this.parentElement.classList.remove("focused");
      }
    });
  });
});

// Login handler
async function handleLogin(e) {
  e.preventDefault();

  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;
  const loginBtn = document.getElementById("loginBtn");
  const loginSpinner = document.getElementById("loginSpinner");
  const btnText = loginBtn.querySelector(".btn-text");

  // Show loading state
  btnText.style.display = "none";
  loginSpinner.style.display = "block";
  loginBtn.disabled = true;

  // Simulate API call
  setTimeout(() => {
    if (email && password) {
      // Success - redirect to homepage
      window.location.href = "index.html";
    } else {
      // Error handling
      alert("Please fill in all fields");
      btnText.style.display = "block";
      loginSpinner.style.display = "none";
      loginBtn.disabled = false;
    }
  }, 2000);
}

// Registration step navigation
function nextStep(step) {
  if (validateCurrentStep()) {
    // Hide current step
    document.getElementById(`registerForm${currentStep}`).style.display =
      "none";

    // Update progress bar
    document.getElementById(`step${currentStep}`).classList.remove("active");
    if (currentStep < 3) {
      document.getElementById(`line${currentStep}`).classList.add("active");
    }

    // Show next step
    currentStep = step;
    document.getElementById(`registerForm${currentStep}`).style.display =
      "block";
    document.getElementById(`step${currentStep}`).classList.add("active");

    // Add slide animation
    const currentForm = document.getElementById(`registerForm${currentStep}`);
    currentForm.style.opacity = "0";
    currentForm.style.transform = "translateX(30px)";

    setTimeout(() => {
      currentForm.style.transition = "all 0.3s ease";
      currentForm.style.opacity = "1";
      currentForm.style.transform = "translateX(0)";
    }, 50);
  }
}

function prevStep(step) {
  // Hide current step
  document.getElementById(`registerForm${currentStep}`).style.display = "none";

  // Update progress bar
  document.getElementById(`step${currentStep}`).classList.remove("active");
  if (currentStep > 1) {
    document
      .getElementById(`line${currentStep - 1}`)
      .classList.remove("active");
  }

  // Show previous step
  currentStep = step;
  document.getElementById(`registerForm${currentStep}`).style.display = "block";
  document.getElementById(`step${currentStep}`).classList.add("active");

  // Add slide animation
  const currentForm = document.getElementById(`registerForm${currentStep}`);
  currentForm.style.opacity = "0";
  currentForm.style.transform = "translateX(-30px)";

  setTimeout(() => {
    currentForm.style.transition = "all 0.3s ease";
    currentForm.style.opacity = "1";
    currentForm.style.transform = "translateX(0)";
  }, 50);
}

function validateCurrentStep() {
  const currentForm = document.getElementById(`registerForm${currentStep}`);
  const inputs = currentForm.querySelectorAll(
    "input[required], select[required]"
  );

  for (const input of inputs) {
    if (!input.value.trim()) {
      input.focus();
      input.style.borderColor = "#ef4444";
      setTimeout(() => {
        input.style.borderColor = "";
      }, 3000);
      return false;
    }
  }

  // Additional validation for step 3
  if (currentStep === 3) {
    const password = document.getElementById("regPassword").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    if (password !== confirmPassword) {
      alert("Passwords do not match");
      return false;
    }

    if (password.length < 8) {
      alert("Password must be at least 8 characters long");
      return false;
    }
  }

  return true;
}

// Register handler

// Add input validation animations
document.addEventListener("DOMContentLoaded", () => {
  const inputs = document.querySelectorAll(".form-input");

  inputs.forEach((input) => {
    input.addEventListener("invalid", function () {
      this.style.borderColor = "#ef4444";
      this.style.animation = "shake 0.5s ease-in-out";
    });

    input.addEventListener("input", function () {
      this.style.borderColor = "";
      this.style.animation = "";
    });
  });
});

// Add shake animation for validation errors
const style = document.createElement("style");
style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
`;
document.head.appendChild(style);
