function togglePassword() {
    let password = document.getElementById("password");
    let confirmPassword = document.getElementById("confirmPassword");

    if (password.type === "password") {
        password.type = "text";
        confirmPassword.type = "text";
    } else {
        password.type = "password";
        confirmPassword.type = "password";
    }
}

document.getElementById("signupForm").addEventListener("submit", function (e) {
    let isValid = true;

    // Reset errors
    document.querySelectorAll(".error-msg").forEach(span => span.textContent = "");

    // 1. Name validation
    const nameInput = document.getElementById("name");
    const nameValue = nameInput.value.trim();
    if (nameValue.length < 2) {
        document.getElementById("nameError").textContent = "Full Name must be at least 2 characters.";
        isValid = false;
    } else if (!/^[a-zA-Z\s'-]+$/.test(nameValue)) {
        document.getElementById("nameError").textContent = "Full Name can only contain letters, spaces, hyphens, and apostrophes.";
        isValid = false;
    }

    // 2. Username validation
    const usernameInput = document.getElementById("username");
    const usernameValue = usernameInput.value.trim();
    if (usernameValue.length < 3 || usernameValue.length > 20) {
        document.getElementById("usernameError").textContent = "Username must be between 3 and 20 characters.";
        isValid = false;
    } else if (!/^[a-zA-Z0-9_-]+$/.test(usernameValue)) {
        document.getElementById("usernameError").textContent = "Username can only contain letters, numbers, underscores, and hyphens.";
        isValid = false;
    }

    // 3. Email validation
    const emailInput = document.getElementById("email");
    const emailValue = emailInput.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(emailValue)) {
        document.getElementById("emailError").textContent = "Please enter a valid email address.";
        isValid = false;
    }

    // 4. Password validation
    const passwordInput = document.getElementById("password");
    const passwordValue = passwordInput.value;
    
    if (passwordValue.length < 8) {
        document.getElementById("passwordError").textContent = "Password must be at least 8 characters.";
        isValid = false;
    } else if (!/[A-Z]/.test(passwordValue)) {
        document.getElementById("passwordError").textContent = "Password must contain at least one uppercase letter.";
        isValid = false;
    } else if (!/[a-z]/.test(passwordValue)) {
        document.getElementById("passwordError").textContent = "Password must contain at least one lowercase letter.";
        isValid = false;
    } else if (!/[0-9]/.test(passwordValue)) {
        document.getElementById("passwordError").textContent = "Password must contain at least one number.";
        isValid = false;
    } else if (!/[^a-zA-Z0-9]/.test(passwordValue)) {
        document.getElementById("passwordError").textContent = "Password must contain at least one special character.";
        isValid = false;
    }

    // 5. Confirm Password validation
    const confirmPasswordInput = document.getElementById("confirmPassword");
    const confirmPasswordValue = confirmPasswordInput.value;
    if (passwordValue !== confirmPasswordValue) {
        document.getElementById("confirmPasswordError").textContent = "Passwords do not match.";
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }
});