// Temporary frontend "database"
let users = {};

const loginForm = document.getElementById("loginForm");
const loginMessage = document.getElementById("loginMessage");

loginForm.addEventListener("submit", function(e){
    e.preventDefault(); // prevent page refresh

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    // Validate email
    if (!email.endsWith("@student.fatima.edu.ph")) {
        loginMessage.style.color = "red";
        loginMessage.textContent = "Please use your Fatima Google Account only.";
        return;
    }

    // Check if new user
    if (!users[email]) {
        if (!password) {
            loginMessage.style.color = "red";
            loginMessage.textContent = "Password is required to register.";
            return;
        }
        // Register user
        users[email] = { password: password };
        loginMessage.style.color = "green";
        loginMessage.textContent = "Registration successful! Redirecting...";
        setTimeout(() => window.location.href = "rooms.html", 1500);
    } else {
        // Existing user, check password
        if (users[email].password !== password) {
            loginMessage.style.color = "red";
            loginMessage.textContent = "Incorrect password. Try again.";
            return;
        }
        loginMessage.style.color = "green";
        loginMessage.textContent = "Login successful! Redirecting...";
        setTimeout(() => window.location.href = "rooms.html", 1000);
    }
});
