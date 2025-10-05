<?php
include_once 'includes/auth.php';
$auth = new Auth();

if ($auth->isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centra Mart- Stock Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="assets/images/centra mart.png" type="image/x-icon">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-96">
            <div class="text-center mb-8">
                <img src="assets/images/centra mart.png" alt="CentraMart">
            
            <form id="loginForm">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="username">
                        Username
                    </label>
                    <input type="text" id="username" name="username" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                        Password
                    </label>
                    <input type="password" id="password" name="password" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>
                
                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </button>
            </form>
            
            <div id="message" class="mt-4 text-center hidden"></div>
        </div>
    </div>

    <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const messageDiv = document.getElementById('message');

        // collect form values manually
        const payload = {
            username: document.getElementById('username').value,
            password: document.getElementById('password').value
        };
        
        fetch('ajax/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'  // tell server we send JSON
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.text()) // first get raw response
        .then(text => {
            console.log("Raw server response:", text);

            let data;
            try {
                data = JSON.parse(text); // try parse JSON
            } catch (e) {
                console.error("Invalid JSON:", e);
                throw new Error("Server did not return valid JSON. Check raw output above.");
            }

            if (data.success) {
                messageDiv.className = 'mt-4 text-center text-green-600';
                messageDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i>' + data.message;
                messageDiv.classList.remove('hidden');
                setTimeout(() => {
                    window.location.href = 'dashboard.php';
                }, 1000);
            } else {
                messageDiv.className = 'mt-4 text-center text-red-600';
                messageDiv.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i>' + data.message;
                messageDiv.classList.remove('hidden');
            }
        })
        .catch(error => {
            console.error("Fetch/Parsing error:", error);
            messageDiv.className = 'mt-4 text-center text-red-600';
            messageDiv.innerHTML = 'An unexpected error occurred. Check console for details.';
            messageDiv.classList.remove('hidden');
        });
    });
</script>

</body>
</html>
