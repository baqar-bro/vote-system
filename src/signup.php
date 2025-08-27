<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background-color: #1E2A47;
    }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen">
  <div class="bg-white p-10 rounded-xl shadow-xl w-full max-w-md">
  <?php
            if(isset($_GET['error'])){
                if($_GET['error'] == 'ys'){
                   echo '<p class="text-red-600 underline italic capitalize">incorect information</p>';
                }
            }elseif(isset($_GET['emp']) && $_GET['emp'] == 'ys'){
                echo '<p class="text-red-600 underline italic capitalize">plz fill out the given feilds</p>';
            } 
             ?>
    <h2 class="text-3xl font-bold text-center text-[#1E2A47] mb-6">Create Account</h2>
    <form action="query.php" method="POST" class="space-y-5">
      <div>
        <label for="name" class="block text-gray-700 font-medium">Name</label>
        <input type="text" id="name" name="username" required
               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#1E2A47]" />
      </div>
      <div>
        <label for="email" class="block text-gray-700 font-medium">Email</label>
        <input type="email" id="email" name="useremail" required
               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#1E2A47]" />
      </div>
      <div>
        <label for="password" class="block text-gray-700 font-medium">Password</label>
        <input type="text" id="password" required
               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#1E2A47]" />
      </div>
      <div>
      <div>
        <label for="confirm_password" class="block text-gray-700 font-medium">Confirm Password</label>
        <input type="password" id="confirm_password" name="user_confirm_password" required
               class="w-full  px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#1E2A47]" />
      </div>
      <input type="submit" value="Sign Up" name="signup"
              class="w-full mt-3 bg-[#1E2A47] hover:bg-[#162033] text-white py-2 rounded-md font-semibold transition">
    </form>
    <p class="text-center text-sm text-gray-600 mt-6">
      Already have an account?
      <a href="index.php" class="text-[#1E2A47] hover:underline font-medium">Log in</a>
    </p>
  </div>
</body>
</html>
