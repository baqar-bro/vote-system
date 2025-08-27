<?php include_once('conn.php'); ?>
<?php include_once('functions.php'); ?>
<?php
 session_start(); 
$mail = $_SESSION['user_mail'];
$pass = $_SESSION['user_pass'];
if($mail === 'Abdullah@gmail.com'){
?>
<!doctype html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="./output.css" rel="stylesheet">
</head>
<body>
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <div class="sticky top-0 w-64 bg-gray-800 text-white p-6 space-y-6 h-screen">
        <!-- Sidebar Content -->
        <div class="space-y-4">
            <div class="hover:bg-gray-700 p-3 rounded-md">
                <a href="admin_panel.php" class="block">Home</a>
            </div>
            <div class="hover:bg-gray-700 p-3 rounded-md">
                <a href="election.php" class="block">Elections</a>
            </div>
            <div class="hover:bg-gray-700 p-3 rounded-md">
                <a href="cadidates.php" class="block">Candicates</a>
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

  <div class="max-w-xl mx-auto bg-white p-8 rounded shadow">
    <?php
    if(isset($_GET['wrk'])){
        if($_GET['wrk'] == 'ok'){
            echo '<p class="text-green-600 underline italic capitalize">election created</p>';
        }elseif($_GET['wrk'] == 'no'){
            echo '<p class="text-red-600 underline italic capitalize">something wrong! please check your data</p>';
        }
    }
    ?>
     <div class="text-center uppercase mb-5">php server time : <?php datetime(); ?></div>
    <h2 class="text-4xl text-center uppercase mb-6 text-gray-800">Create Election</h2>
    
    <form action="query.php" method="POST" class="space-y-4">
      <!-- Election Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Election Title</label>
        <input type="text" name="title" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
      </div>

      <!-- Election Description -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Election Description</label>
        <textarea name="description" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"></textarea>
      </div>

      <!-- Election Seats -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1 capitalize">number of seats</label>
        <input type="number" name="seats" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
      </div>

      <!-- Create Time -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Create Time</label>
        <input type="datetime-local" name="create_time" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
      </div>

      <!-- End Time -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
        <input type="datetime-local" name="end_time" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
      </div>

      <!-- Submit Button -->
      <div>
      <input type="submit" value="create" name="create"
      class="w-full mt-3 bg-[#1E2A47] hover:bg-[#162033] text-white py-2 rounded-md font-semibold transition">
      </div>
    </form>
  </div>


    </div>
</div>
</div>
</body>
</html>
<?php }else{
    header('location:index.php');
    exit();
} ?>