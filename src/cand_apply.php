<?php include_once('conn.php'); ?>
<?php
 session_start(); 
$mail = $_SESSION['user_mail'];
$pass = $_SESSION['user_pass'];
if(!empty($mail) && !empty($pass)){
?>
<!doctype html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="./output.css" rel="stylesheet">
  <style>
    .n{
        display:flex;
        justify-content:space-between;
        align-items:center;
        width:100%;
        height:100%;
        margin-top:20px;
    }
    .delete-btn {
  background-color: skyblue;        /* Red color */
  color: #fff;                      /* White text */
  padding: 10px 20px;               /* Space around text */
  border: none;                     /* No border */
  border-radius: 6px;               /* Rounded corners */
  text-decoration: none;            /* Remove underline */
  font-size: 16px;                  /* Font size */
  font-weight: 500;                 /* Medium weight */
  cursor: pointer;                  /* Pointer cursor */
  transition: background-color 0.3s ease, box-shadow 0.3s ease;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15); /* Subtle shadow */
  display: inline-block;    
  text-transform:uppercase;        /* So padding applies */
}

.delete-btn:hover {
  background-color: #4682B4;        /* Darker red on hover */
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25); /* Deeper shadow */
}

    
  </style>
  
</head>
<body>
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <div class="sticky top-0 w-64 bg-gray-800 text-white p-6 space-y-6 h-screen">
        <!-- Sidebar Content -->
        <div class="space-y-4">
            <div class="hover:bg-gray-700 p-3 rounded-md">
                <a href="user_panel.php" class="block">Home</a>
            </div>
            <div class="hover:bg-gray-700 p-3 rounded-md">
                <a href="job.php" class="block">Candicates</a>
            </div>
            <div class="hover:bg-gray-700 p-3 rounded-md">
                <a href="#" class="block">Voters</a>
            </div>
            <div class="hover:bg-gray-700 p-3 rounded-md">
                <a href="#" class="block">Services</a>
            </div>
            <div class='absolute bottom-0 py-5 capitalize'>
            <a href="query.php?logout=done">logout from your account</a>
        </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-6">
        <?php 
        if(isset($_GET['cand'])){

            $election_id = $_GET['cand'];
            $select_query = "SELECT * FROM `elections` WHERE `election_id` = '$election_id'";
            $select_exe = mysqli_query($connection,$select_query);
            if (mysqli_num_rows($select_exe) > 0) {
                $fetch_array = mysqli_fetch_array($select_exe);
            } 
            
        }
        ?>
        <?php 
        
        if(!empty($mail) && !empty($pass)){ 
            $select_users = "SELECT * FROM `users` WHERE `user_mail` = '$mail' AND `user_pass` = '$pass'";
            $execute_users = mysqli_query($connection,$select_users);
            $fetch_users = mysqli_fetch_array($execute_users);
        }
        
        ?>

    <form action="query.php" method="POST" class="max-w-md mx-auto p-6 bg-white rounded shadow">
  <h2 class="text-2xl font-bold mb-4 text-center">[ <?php echo $_SESSION['user_mail']; ?> ] <br> You Apply As Candicate for <br> <?php echo $fetch_array['election_title'] ?></h2>

  <!-- First Name -->
  <div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
    <input type="text" name="cand_first_name" class="w-full border border-gray-300 rounded px-3 py-2" required>
  </div>

  <!-- Last Name -->
  <div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
    <input type="text" name="cand_last_name" class="w-full border border-gray-300 rounded px-3 py-2" required>
  </div>

  <!-- Election ID (could be hidden or dropdown) -->
  <div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">why do you want this role ?</label>
    <textarea name="description" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"></textarea>
  </div>
  <!-- Election id -->
  <div class="mb-4 hidden">
    <label class="block text-sm font-medium text-gray-700 mb-1">Election id</label>
    <input type="hidden" name="election_id" value=<?php echo $election_id ;?>>
  </div>
  <!-- User id -->
  <div class="mb-4 hidden">
    <label class="block text-sm font-medium text-gray-700 mb-1">User id</label>
    <input type="hidden" name="user_id" value=<?php echo $fetch_users['user_id'] ?>>
  </div>

  <!-- Submit Button -->
  <div>
    <input type="submit" name="apply" value="Apply as Candidate" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
  </div>
</form>


    </div>
</div>
</div>
<script src="script.js"></script>
</body>
</html>
<?php }else{
    header('location:index.php');
    exit();
} ?>