<?php include_once('conn.php'); ?>
<?php include_once('functions.php'); ?>
<?php
 session_start(); 
$mail = $_SESSION['user_mail'];
$pass = $_SESSION['user_pass'];
if($mail && $pass){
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
    .apply-btn {
  background-color: skyblue;        
  color: #fff;                      
  padding: 10px 20px;               
  border: none;                     
  border-radius: 6px;               
  text-decoration: none;            
  font-size: 16px;                  
  font-weight: 500;                 
  cursor: pointer;                  
  transition: background-color 0.3s ease, box-shadow 0.3s ease;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15); 
  display: inline-block;    
  text-transform:uppercase;   
}

.apply-btn:hover {
  background-color: #4682B4;        
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25); 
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
                <a href="voting.php" class="block">voting</a>
            </div>
            <div class="hover:bg-gray-700 p-3 rounded-md">
                <a href="user_app.php" class="block">application status</a>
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
    if(isset($_GET['del'])){
        if($_GET['del'] == 'ok'){
            echo '<p class="text-green-600 underline italic capitalize">election deleted</p>';
        }elseif($_GET['del'] == 'err'){
            echo '<p class="text-red-600 underline italic capitalize">something wrong!</p>';
        }
    }elseif(isset($_GET['cand'])){
        if($_GET['cand'] == 'ys'){
            echo '<p class="text-green-600 underline italic capitalize">your application is under consideration!</p>';
        }elseif($_GET['cand'] == 'err'){
            echo '<p class="text-red-600 underline italic capitalize">something wrong!</p>';
        }
    }elseif(isset($_GET['twice'])){
        if($_GET['twice'] == 'ys'){
            echo '<p class="text-red-600 underline italic capitalize">you can apply only once!</p>';
        }
    }
    ?>
      <h1 class="uppercase text-center text-4xl border-2 rounded-md bg-gray-200 p-2">your application status</h1> 
<?php 

$select_query = $connection->prepare("SELECT * FROM `candidates` AS c 
                left join `elections` AS e ON c.election_id = e.election_id
                left join `users` AS u ON c.user_id = u.user_id WHERE `user_mail` = ?");
$select_query->bind_param('s',$mail);  
$select_query->execute();           
if(!empty($get_result = $select_query->get_result()) && $get_result->num_rows > 0){
    while($fetch_result = $get_result->fetch_assoc()): ?>
    <div class="flex justify-between items-center p-5 rounded shadow-md mt-5">
    <div class="flex flex-col gap-3">
        <div class="text-2xl text-left uppercase"><?php echo $fetch_result['candidate_name']; ?></div>
        <div class="text-xl text-left capitalize"><?php echo $fetch_result['election_title']; ?></div>
        <div class="text-xs text-left capitalize"><?php echo $fetch_result['candicate_motive']; ?></div>
    </div>
    <div>
     <?php 
     if(!empty($fetch_result['candidate_req'])){
        if($fetch_result['candidate_req'] === "accepted"){
            echo '<div class="text-green-600 uppercase text-right">' .$fetch_result['candidate_req'].'</div>';
        }elseif($fetch_result['candidate_req'] === "declined"){
            echo '<div class="text-red-600 uppercase text-right">' .$fetch_result['candidate_req'].'</div>';
        }
     }else{
        echo '<div class="uppercase text-right">pending...</div>';
    }
     ?>
    </div>
</div>

<?php endwhile; } else {
    echo '<div class="flex justify-center items-center text-3xl opacity-50 uppercase text-red-600 w-full h-screen">no application has been made!</div>';
}              
?>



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