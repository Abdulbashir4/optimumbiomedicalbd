<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-100 to-blue-200 p-4">

<div class="bg-white w-full max-w-md p-6 md:p-8 rounded-2xl shadow-xl">

<h2 class="text-2xl md:text-3xl font-bold text-center mb-6 text-gray-800">
Login
</h2>

<input id="username"
       class="w-full border border-gray-300 p-3 mb-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
       placeholder="Username">

<input id="password"
       type="password"
       class="w-full border border-gray-300 p-3 mb-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
       placeholder="Password">

<button onclick="login()"
        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold transition duration-200">
Login
</button>

<p id="msg" class="text-red-500 text-center mt-4 text-sm"></p>

<div class="text-center mt-6 text-sm">
    <span class="text-gray-600">Don't have an account?</span>
    <a class="underline text-indigo-600 hover:text-indigo-800 ml-1"
       href="../register.php">
       Register
    </a>
</div>

</div>

<script>
function login() {
    fetch("ajax_login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `username=${encodeURIComponent(username.value)}&password=${encodeURIComponent(password.value)}`
    })
    .then(res => res.text())
    .then(text => {
        console.log("SERVER RESPONSE:", text);
        let data = JSON.parse(text);

        if (data.success) {
            window.location.href = "index.php";
        } else {
            msg.innerText = data.message;
        }
    })
    .catch(err => {
        msg.innerText = "Server Error";
        console.error(err);
    });
}
</script>

</body>
</html>
