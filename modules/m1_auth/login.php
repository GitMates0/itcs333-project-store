<!DOCTYPE html> 
<html> 
<head> 
<title>Authentication System</title>

<style>
body {
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    background-color: #edf0ff;
    margin: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

#login-section, 
#registration-section,
#account-section {
background-color: #779aec;
padding: 20px; 
width: 600px;
height: 380px;
border-radius: 12px;
box-shadow: 0 4px 12px rgba(0,0,0,0.15);
box-sizing: border-box;
}

h2 {
    text-align: center;
    color: #1f2937;
    margin-bottom: 20px;
}

input {
width: 100%; 
padding: 10px;
margin-top: 5px;
margin-bottom: 15px;
border: 1px solid #ccc;
border-radius: 6px;
box-sizing: border-box;
}

form button[type="submit"] {
    width: 60%;
    padding: 8px 12px;
    background-color: #0e2658;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
    display: block !important;
    margin: 10px auto !important;
}
.switch-row {
    text-align: center;
    margin-top: 12px;
    text-decoration: none;
    color: #0f172a;
}

.switch-reg, .switch-log,
.switch-reg:visited, .switch-log:visited {
    background: none !important;
    background-color: transparent !important;
    border: none !important;
    box-shadow:none !important;
    padding: 0 !important;
    color: #0e2658;
    font-weight: bold;
    text-decoration: underline;
    cursor: pointer;
}

.switch-reg:hover,.switch-log:hover {
    background: transparent !important;
    background-color: transparent !important;
    color: #6b707e !important;
}


#auth-message {
    padding: 12px;
    margin: 15px 0;
    border-radius: 6px;
    font-size: 14px;
}
#auth-message.succes {
    background-color: #d1fae5 ;
    color: #065f46;
    border: 1px solid #10b981;
}
#auth-message.error {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #ef4444;
}
#logout-button {
    background-color: #dc2626;
    color: white;
    padding: 10px 20px;
    border: none; 
    border-radius: 6px;
    cursor: pointer;
}
#logout-buttom:hover {
    background-color: #b91c1c;
}

</style> 




</head> 

<body> 

<h1>Campus Marketplace System</h1>
<div id = "auth-message" hidden></div>

 <!-- فورم خاص في قسم تسجيل الدخول  -->
<form id ="login-section"> 
    <h2>Login</h2>
        <label for="log-username">Username:</label>
        <input type ="text" id="log-username" name="username">

        <label for="log-password">Password:</label>
        <input type="password" id="log-password" name="password">

        <button type="submit">Login</button>
        
        <div class = "switch-row">
            Don't have an acoount?
            <a href="#" id = "go-to-register" class="switch-reg">Register</a>
        </div>
    </form>


    <!-- فورم خاص في انشاء الحساب -->
<form id="registration-section" hidden> 
    <h2>Register</h2>
        <label for ="reg-username">Username:</label>    
        <input type ="text" id ="reg-username" name ="username">

        <label for ="req-password">Password:</label>
        <input type ="password" id ="reg-password" name ="password">

        <button type ="submit">Register</button>

        <div class ="switch-row"> 
            Already have an account? 
            <a href="#" id ="go-to-login" class ="switch-log">Login</a>
        </div>
</form>


<!-- ادخل على حسابي  -->
<div id="account-section" hidden>
<h2>My Account</h2>
<p id="current-username">Username is: </p>

<!-- زر تسجيل الخروج -->
<button type="button" id ="logout-button">Logout</button>
</div>
<script src="auth.js"></script>
</body>

</html>


