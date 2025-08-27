  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#1E2A47] flex justify-center items-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-80">
    <?php
            if(isset($_GET['err'])){
                if($_GET['err'] == 'ys'){
                   echo '<p class="text-red-600 underline italic capitalize">incorect username or password</p>';
                }
            }elseif(isset($_GET['logged_out']) && $_GET['logged_out'] == 'true'){
                echo '<p class="text-green-600 underline italic capitalize">logout sucessfully</p>';
            }elseif(isset($_GET['signup']) && $_GET['signup'] == 'ok'){
                echo '<p class="text-green-600 underline italic capitalize">enter email and password</p>';
            } 
             ?>
        <h2 class="text-2xl font-semibold text-[#1E2A47] text-center mb-8">Login</h2>
        <form action="query.php" method="POST">
            <div class="mb-6">
                <label for="username" class="block text-[#1E2A47] mb-2">Username</label>
                <input type="mail" id="username" name="mail" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#1E2A47]" required>
            </div>
            <div class="mb-6">
                <label for="password" class="block text-[#1E2A47] mb-2">Password</label>
                <input type="password" id="password" name="password" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#1E2A47]" required>
            </div>
            <div class="py-5">
                <p class="capitalize italic">don't have an account <a href="signup.php" class="underline text-[13px] text-blue-800 mb-5 mt-5 capitalize">sign up</a></p>
            </div>
            <input type="submit" name="submit" class="w-full p-3 bg-[#1E2A47] text-white rounded-md hover:bg-[#354A77] focus:outline-none" value="login">
        </form>
    </div>
</body>
</html>
