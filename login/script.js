function showPassword() {
    let password = document.getElementById("password");
    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }
}

document.getElementById("loginForm").addEventListener("submit", function (e) {
    let isValid = true;

    // Reset errors
    document.querySelectorAll(".error-msg").forEach(span => span.textContent = "");

    const identifierInput = document.getElementById("identifier");
    const identifierValue = identifierInput.value.trim();
    if (!identifierValue) {
        document.getElementById("identifierError").textContent = "Username or Email is required.";
        isValid = false;
    }

    const passwordInput = document.getElementById("password");
    const passwordValue = passwordInput.value;
    if (!passwordValue) {
        document.getElementById("passwordError").textContent = "Password is required.";
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }
});