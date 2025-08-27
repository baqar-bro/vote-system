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
    <h2 class="text-4xl text-center uppercase mb-6 text-gray-800">edit Election</h2>

    <?php 
if(isset($_GET['edit'])){
    $election_id = $_GET['edit'];
    $select_election = $connection->prepare('SELECT * FROM `elections` WHERE `election_id` = ?');
    $select_election->bind_param('i',$election_id);
    if($select_election->execute()){
        $get_election = $select_election->get_result();
        $fetch_result = $get_election->fetch_assoc(); ?>
    
    <form action="query.php" method="POST" class="space-y-4">
      <!-- Election Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Election Title</label>
        <input type="text" name="edit_title" value="<?php echo $fetch_result['election_title']; ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
        <input type="hidden" name="election_id" value="<?php echo $fetch_result['election_id']; ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
      </div>

      <!-- Election Description -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Election Description</label>
        <input type="text" name="edit_description" value="<?php echo $fetch_result['election_desc']; ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"></textarea>
      </div>

      <!-- Election Seats -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1 capitalize">number of seats</label>
        <input type="number" name="edit_seats" value="<?php echo $fetch_result['election_seats']; ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
      </div>

      <!-- Create Time -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Create Time</label>
        <input type="datetime-local" name="edit_create_time" value="<?php echo $fetch_result['election_start']; ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
      </div>

      <!-- End Time -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
        <input type="datetime-local" name="edit_end_time" value="<?php echo $fetch_result['election_end']; ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
      </div>

      <!-- Submit Button -->
      <div>
      <input type="submit" value="submit" name="edit_submit"
      class="w-full mt-3 bg-[#1E2A47] hover:bg-[#162033] text-white py-2 rounded-md font-semibold transition">
      </div>
    </form>
    <?php
}else{
    header('location:election.php?err=invalid');
    exit();
}
}
?>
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