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
    <div class="sticky md:block top-0 w-64 bg-gray-800 text-white p-6 space-y-6 h-screen">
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
    <h1 class="uppercase text-center text-4xl border-2 rounded-md bg-gray-200 p-2">apply for elections</h1>
    <h1 class="uppercase text-center text-2xl border-2 rounded-md text-[#1F2937] p-2 mt-3"><?php datetime(); ?></h1>
<?php  
$select = 'SELECT * FROM `elections`';
$execute_select = mysqli_query($connection,$select);
while($data_fetch = mysqli_fetch_array($execute_select)):
    $e_start = $data_fetch['election_start'];
    $e_end = $data_fetch['election_end'];
    $convert_s = (new DateTime($e_start))->format('Y-m-d h:i:s A');
    $convert_e = (new DateTime($e_end))->format('Y-m-d h:i:s A');    
    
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
            <div class="text-green-600">Start at : <?php echo $convert_s; ?></div>
            <div class="text-red-600">End on : <?php echo $convert_e; ?></div>
            <?php 
            $candidate_req = "accepted";
            $count_query = $connection->prepare("SELECT COUNT(*) AS candidates_numbers FROM `candidates` WHERE `election_id` = ? AND `candidate_req` = ? ");
            $count_query->bind_param('is',$data_fetch['election_id'],$candidate_req);
            if($count_query->execute()){
                $get_candidate = $count_query->get_result();
                $fetch_candidates = $get_candidate->fetch_assoc();
                $remaning_candidates = $data_fetch['election_seats'] - $fetch_candidates['candidates_numbers'];
            }
            ?>
            <div class="capitalize">total applications : <?php echo $data_fetch['election_seats'];?> </div>
            <div class="capitalize">remaning_applications : <?php echo $remaning_candidates; ?></div>
        </div>

        <div>
            <?php electionstatus($data_fetch['election_start'], $data_fetch['election_end'],$data_fetch['election_id']); ?> 
        </div>

    </div>
</div>
<?php endwhile; ?>


    </div>
</div>
</div>
<script>
    alert("hello " + <?php echo $_SESSION['user_mail'] ?>);
</script>
</body>
</html>
<?php }else{
    header('location:index.php');
    exit();
} ?>