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
    if(isset($_GET['req'])){
        if($_GET['req'] == 'acc'){
            echo '<p class="text-green-600 underline italic capitalize">request accepted!</p>';
        }elseif($_GET['req'] == 'dec'){
            echo '<p class="text-red-600 underline italic capitalize">request declined!</p>';
        }elseif($_GET['req'] == 'err'){
            echo '<p class="text-red-600 underline italic capitalize">something went wrong!</p>';
        }
    }
    ?>

        <h1 class="uppercase text-center text-4xl border-2 rounded-md bg-gray-200 p-2">all candidates</h1>
        <table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-6 py-3 text-left text-xl font-medium text-gray-500 uppercase tracking-wider">#ID</th>
            <th class="px-6 py-3 text-left text-xl font-medium text-gray-500 uppercase tracking-wider">Candidate</th>
            <th class="px-6 py-3 text-left text-xl font-medium text-gray-500 uppercase tracking-wider">Motive</th>
            <th class="px-6 py-3 text-left text-xl font-medium text-gray-500 uppercase tracking-wider">Election</th>
            <th class="px-6 py-3 text-left text-xl font-medium text-gray-500 uppercase tracking-wider">Email</th>
            <th class="px-6 py-3 text-center text-xl font-medium text-gray-500 uppercase tracking-wider">Action</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        <?php
        $select_query = $connection->prepare(" SELECT * FROM 
            candidates AS c 
            LEFT JOIN elections AS e ON e.election_id = c.election_id
            LEFT JOIN users AS u ON u.user_id = c.user_id
        ");

        if ($select_query->execute()) {
            $execute_result = $select_query->get_result();
            while ($display_data = $execute_result->fetch_assoc()):
        ?>
        <tr>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black uppercase"><?php echo $display_data['candidate_id']; ?></td>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black uppercase"><?php echo $display_data['candidate_name']; ?></td>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black uppercase"><?php echo $display_data['candicate_motive']; ?></td>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black uppercase"><?php echo $display_data['election_title']; ?></td>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black"><?php echo $display_data['user_mail']; ?></td>
            <td class="px-6 py-3 text-left text-xs font-medium text-black border-2 border-black">
                <div class="flex space-x-[2px] justify-center capitalize">
                    <?php if (!empty($display_data['candidate_req'])) {
                        echo $display_data['candidate_req'];
                    } else { ?>
                        <a href="query.php?acc=<?php echo $display_data['candidate_id']; ?>" class="px-[20px] py-[4px] border border-green-500 text-green-500 rounded capitalize">accept</a>
                        <a href="query.php?dec=<?php echo $display_data['candidate_id']; ?>" class="px-[20px] py-[4px] border border-red-600 text-red-600 rounded capitalize">decline</a>
                    <?php } ?>
                </div>
            </td>
        </tr>
        <?php 
            endwhile;
        } else {
            header('Location: admin.php?exe-err=ys');
            exit;
        } 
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