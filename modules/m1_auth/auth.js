
const loginForm = document.getElementById("login-section");
const registerSection = document.getElementById("registration-section");
const currentUsername = document.getElementById("current-username");
const logoutButton = document.getElementById("logout-button");
const accountSection = document.getElementById("account-section");
const showRegister = document.getElementById("go-to-register");
const showLogin = document.getElementById("go-to-login");
const authMessage = document.getElementById("auth-message");



// قسم خاص في تسجيل الدخول
loginForm.addEventListener("submit", async function(event) {
    event.preventDefault();

    const username = document.getElementById("log-username").value.trim();
    const password = document.getElementById("log-password").value;


try {
    const response = await fetch("/api/auth/login",{method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify({username:username, password:password})});

const data = await response.json();

if(!response.ok) {
    showMessage(getErrorMessage(data), "error");
    return;
}

loginForm.hidden = true;
registerSection.hidden = true;
accountSection.hidden = false;

currentUsername.textContent = "Welcome! " + data.username;

showMessage("Login successful! welcome " + data.username, "success");

} 
catch(error) {
    console.error("Login error:", error);
    alert("Unable to connect to server.");
}
});
// نهاية قسم تسجيل الدخول





// قسم خاص في تسجيل الخروج
logoutButton.addEventListener("click", async function() {

try {
    const response = await fetch("/api/auth/logout", {method: "POST"});

const data = await response.json();

if (!response.ok) {
    showMessage(getErrorMessage(data), "error");
    return;
}
accountSection.hidden = true;
loginForm.hidden = false; 
registerSection.hidden = true; 

document.getElementById("log-username").value = "";
document.getElementById("log-password").value = "";

showMessage("logged out successfully!", "success");
}
catch (error){
    console.error("logout error:", error);
    showMessage("Unable to connect to server.", "error");
}
});
// نهاية تسجيل الخروج


// قسم خاص في تسجيل مستخدم جديد 
registerSection.addEventListener("submit", async function(event) {
event.preventDefault()

const username = document.getElementById("reg-username").value.trim();
const password = document.getElementById("reg-password").value;

try {
    const response = await fetch ("/api/auth/register", {method:"POST", 
        headers:{"Content-Type": "application/json"},
        body: JSON.stringify({username: username, password:password})});

        const data = await response.json();

        if(!response.ok){
            showMessage(getErrorMessage(data),"error");
            return;
        }

        showMessage("Registration successful!", "success");

        registerSection.hidden = true;
        loginForm.hidden = false; 

        document.getElementById("log-username").value = username;
        document.getElementById("reg-username").value = "";
        document.getElementById("reg-password").value = "";
    }
catch (error){
    console.error("Registration error:", error);
    showMessage("Unable to connect to server.", "error");
}
});
// نهاية قسم تسجيل مستخدم جديد

showRegister.addEventListener("click", function() {
    hideMessage();
    loginForm.hidden = true;
    registerSection.hidden = false;});

    showLogin.addEventListener("click", function() {
        hideMessage();
        loginForm.hidden = false;
        registerSection.hidden = true;
    });

// عرض الخطا ان وجد
    function showMessage(message, type) {
        authMessage.textContent = message;
        authMessage.className = type;
        authMessage.hidden = false;
    }

    // اخفاء الخطأ اذا كان الفورم صحيح او اخفاء مبدئي
    function hideMessage() {
        authMessage.hidden = true;
        authMessage.textContent = "";
    } 



    function getErrorMessage(data) {
    if (data.error === "VALIDATION") {
        if (data.fields?.username === "required") {
            return "Please enter a username.";
        }
        if (data.fields?.username === "max_length") {
            return "Username must not exceed 50 characters.";
        }
        if (data.fields?.password === "required") {
            return "Please enter a password.";
        }
    }

    if (data.error === "USERNAME_TAKEN") {
        return "This username is already taken.";
    }

    if (data.error === "INVALID_CREDENTIALS") {
        return "Incorrect username or password.";
    }

    return "Something went wrong. Please try again.";
}