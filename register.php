<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Registration</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-100 to-blue-200 p-4">

<div class="bg-white w-full max-w-md p-6 md:p-8 rounded-2xl shadow-xl">

<h2 class="text-2xl md:text-3xl font-bold text-center mb-6 text-gray-800">
Create Account
</h2>

<input id="username" type="text"
class="w-full border border-gray-300 p-3 mb-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
placeholder="Username">

<input id="phone" type="text"
class="w-full border border-gray-300 p-3 mb-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
placeholder="Phone Number">

<input id="password" type="password"
class="w-full border border-gray-300 p-3 mb-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
placeholder="Password">

<input id="confirm_password" type="password"
class="w-full border border-gray-300 p-3 mb-5 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
placeholder="Confirm Password">

<button onclick="register()"
class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-semibold transition duration-200">
Register
</button>

<p id="msg" class="text-center mt-4 text-sm"></p>

<div class="text-center mt-6 text-sm">
<span class="text-gray-600">Already have an account?</span>
<a href="admin/login.php"
class="underline text-indigo-600 hover:text-indigo-800 ml-1">
Login
</a>
</div>

</div>

<script>
function register() {
    msg.innerText = "";

    fetch("ajax_register.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body:
 `username=${encodeURIComponent(username.value)}` +
 `&phone=${encodeURIComponent(phone.value)}` +
 `&password=${encodeURIComponent(password.value)}` +
 `&confirm_password=${encodeURIComponent(confirm_password.value)}`
    })
    .then(res => res.text())
    .then(text => {
        console.log("SERVER RESPONSE:", text);
        let data = JSON.parse(text);

        if (data.success) {
            msg.className = "text-green-600 text-center mt-4 text-sm";
            msg.innerText = "Registration successful!";
        } else {
            msg.className = "text-red-600 text-center mt-4 text-sm";
            msg.innerText = data.message;
        }
    })
    .catch(err => {
        msg.className = "text-red-600 text-center mt-4 text-sm";
        msg.innerText = "Server error";
        console.error(err);
    });
}
</script>

</body>
</html>
