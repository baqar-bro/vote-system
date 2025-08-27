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
                <a href="voting.php" class="block">Voting</a>
            </div>
            <div class="hover:bg-gray-700 p-3 rounded-md">
                <a href="user_app.php" class="block">Application Status</a>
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
    if(isset($_GET['vt'])){
        if($_GET['vt'] == 'dn'){
            echo '<p class="text-green-600 underline italic capitalize">vote submit</p>';
        }elseif($_GET['err'] == 'ys'){
            echo '<p class="text-red-600 underline italic capitalize">something wrong!</p>';
        }
    }elseif(isset($_GET['double']) && $_GET['double'] === 'vote'){
        echo '<p class="text-red-600 underline italic capitalize">you can vote only once !</p>';   
    }
    ?>
        <h1 class="uppercase text-center text-4xl border-2 rounded-md bg-gray-200 p-2">all candidates</h1>
        <table class="min-w-full divide-y divide-gray-200 mt-5">
    <thead class="bg-gray-50">
        <tr>

            <th class="px-6 py-3 text-left text-xl font-medium text-gray-500 uppercase tracking-wider">Candidate</th>
            <th class="px-6 py-3 text-left text-xl font-medium text-gray-500 uppercase tracking-wider">Motive</th>
            <th class="px-6 py-3 text-left text-xl font-medium text-gray-500 uppercase tracking-wider">Election</th>
            <th class="px-6 py-3 text-center text-xl font-medium text-gray-500 uppercase tracking-wider">votes</th>
            <th class="px-6 py-3 text-center text-xl font-medium text-gray-500 uppercase tracking-wider">Action</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        <?php
       if(isset($_GET['cad'])):
        $election_id = $_GET['cad'];
        $select_query = $connection->prepare(" SELECT * FROM 
        candidates AS c 
        LEFT JOIN elections AS e ON e.election_id = c.election_id
        WHERE e.election_id = ? ");
        $select_query->bind_param("i",$election_id);
    if ($select_query->execute()) {
        $execute_result = $select_query->get_result();
        if($execute_result->num_rows > 0){
        while ($display_data = $execute_result->fetch_assoc()):
            if($display_data['candidate_req'] === 'accepted'){
                $cand_id = $display_data['candidate_id'];
                $select_votes = $connection->prepare('SELECT COUNT(*) AS total_votes FROM `votes` WHERE `candidate_id` = ? ');
                $select_votes->bind_param('i',$cand_id);
                if($select_votes->execute()){
                    $get_votes = $select_votes->get_result();
                    $fetch_votes = $get_votes->fetch_assoc();
                    $total_votes = $fetch_votes['total_votes'];
                }
        ?>
        <tr>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black uppercase"><?php echo $display_data['candidate_name']; ?></td>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black uppercase"><?php echo $display_data['candicate_motive']; ?></td>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black uppercase"><?php echo $display_data['election_title']; ?></td>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black uppercase"><?php echo $total_votes; ?></td>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black">
                <div class="flex space-x-[2px] justify-center capitalize">
                <?php 
                    if(!empty($mail) && !empty($pass)){ 
                     $select_users = "SELECT * FROM `users` WHERE `user_mail` = '$mail' AND `user_pass` = '$pass'";
                     $execute_users = mysqli_query($connection,$select_users);
                     $fetch_users = mysqli_fetch_array($execute_users);
        }
        ?>
            <form action="query.php" method="POST">
                    <input type="hidden" name="user_id" value="<?php echo $fetch_users['user_id']; ?>">
                    <input type="hidden" name="candidate_id" value="<?php echo $display_data['candidate_id']; ?>">
                    <input type="submit" name="vote_submit" value="vote" class="delete-btn">
            </form>
                </div>
            </td>
        </tr>
        <?php  
        }else{
            echo '<tr> <td colspan="4" class="px-6 py-3 text-center text-xl font-medium text-gray-500 uppercase tracking-wider">no record found</td> </tr>';
        } endwhile;   }else{
               echo '<tr> <td colspan="4" class="px-6 py-3 text-center text-xl font-medium text-gray-500 uppercase tracking-wider">no record found</td> </tr>';
            }
        } else {
            header('Location: admin.php?exe-err=ys');
            exit;
        } endif;
        ?>
    </tbody>
</table>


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