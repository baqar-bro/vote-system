<?php include_once('conn.php'); ?>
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
    .delete-btn {
  background-color: #dc2626;        /* Red color */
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
  background-color: #b91c1c;        /* Darker red on hover */
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25); /* Deeper shadow */
}
.edit-btn {
  background-color: #F89E62;        /* Red color */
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

.edit-btn:hover {
  background-color: #F78B43;        /* Darker red on hover */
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

    <?php
    if(isset($_GET['del'])){
        if($_GET['del'] == 'ok'){
            echo '<p class="text-green-600 underline italic capitalize">election deleted</p>';
        }elseif($_GET['del'] == 'err'){
            echo '<p class="text-red-600 underline italic capitalize">something wrong!</p>';
        }
    }elseif(isset($_GET['upd'])){
        if($_GET['upd'] == 'ok'){
            echo '<p class="text-green-600 underline italic capitalize">election update</p>';
        }
    }elseif(isset($_GET['err']) && $_GET['err'] == 'invlaid'){
        echo '<p class="text-red-600 underline italic capitalize">something wrong!</p>';
    }
    ?>

        <h1 class="uppercase text-center text-4xl border-2 rounded-md bg-gray-200 p-2">all elections</h1>
<?php  
$select = 'SELECT * FROM `elections`';
$execute_select = mysqli_query($connection,$select);
while($data_fetch = mysqli_fetch_array($execute_select)):
?>
<div class="mt-5 p-3 rounded-md shadow-lg">

<div class="">
    <div class="uppercase text-2xl"><?php echo $data_fetch['election_title']; ?></div>
</div>

<div class="mt-3">
    <?php echo $data_fetch['election_desc']; ?>
</div>

<div class="n">

   <div>
   <div class='text-green-600'>Started at : <?php echo $data_fetch['election_start']; ?></div>
    <div id="current-time"></div>
    <div class="text-red-600">End on : <?php echo $data_fetch['election_end']; ?></div>
   </div>

   <div>
   <a href="edit_election.php?edit=<?php echo $data_fetch['election_id']; ?>" class="edit-btn">edit</a>
   <a href="query.php?del=<?php echo $data_fetch['election_id']; ?>" class="delete-btn">delete</a>
   </div>

</div>
</div>
<?php endwhile ?>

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