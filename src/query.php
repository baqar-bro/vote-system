<!-- login navigation -->
<?php include_once('conn.php');?>
<?php session_start();?>
<?php
if (isset($_POST['submit'])) {
    $_SESSION['user_mail'] = $_POST['mail'];
    $_SESSION['user_pass'] = $_POST['password'];

    $user_mail = $_SESSION['user_mail'];
    $user_pass = $_SESSION['user_pass'];

    $check_query = "SELECT * FROM `users` WHERE `user_mail` = '$user_mail' AND `user_pass` = '$user_pass'";
    $execute_check = mysqli_query($connection, $check_query);

    if($check_fetch = mysqli_fetch_array($execute_check)){;

    if($check_fetch['user_role'] === 'admin'){
        header('location:admin_panel.php?ad_lg=ys');
        exit();
    }elseif($check_fetch['user_role'] === 'user'){
        header('location:user_panel.php?us_lg=ys');
        exit();
    }

    }else{
        header('location:index.php?err=ys');
        exit();
    }
}
?>
<!-- logout -->
<?php
if (isset($_GET['logout']) && $_GET['logout'] === 'done') { 
    session_unset(); 
    session_destroy();                                              
    header("Location:index.php?logged_out=true");
    exit();
}
?>
<!-- sign up -->
 <?php 
 if(isset($_POST['signup'])){
    $_SESSION['sign-user'] = $_POST['username'];
    $_SESSION['sign-email'] = $_POST['useremail'];
    $_SESSION['sign-password'] = $_POST['user_confirm_password'];

    $assign_mail =  $_SESSION['sign-email'];
    $assign_name =  $_SESSION['sign-user'];
    $assign_pass =  $_SESSION['sign-password'];
    
    if(!empty($assign_pass)){
        $insert_query = "INSERT INTO users (`user_name`,`user_mail`,`user_pass`)
        VALUES ('$assign_name','$assign_mail','$assign_pass')";
        $insert_execution = mysqli_query($connection,$insert_query);
        if($insert_execution){
           header('location:index.php?signup=ok');
        }else{
            header('location:signup.php?error=ys');
            exit();
        }
    }else{
        header('location:signup.php?emp=ys');
        exit();
    }

 }
 ?>
 <!-- election creation -->
 <?php 
if (isset($_POST['create'])) {
    $title  = $_POST['title'];
    $desc   = $_POST['description'];
    $seat   = $_POST['seats'];
    $create = $_POST['create_time'];
    $end    = $_POST['end_time'];

    $createtime = date('Y-m-d H:i:s', strtotime($create));
    $endtime    = date('Y-m-d H:i:s', strtotime($end));

    if (!empty($create) && !empty($end)) {
        $create_election = $connection->prepare("INSERT INTO elections (election_title, election_desc, election_seats, election_start, election_end) VALUES (?,?,?,?,?)");
        $create_election->bind_param("ssiss", $title, $desc, $seat, $createtime, $endtime);

        if ($create_election->execute()) {
            header('Location: admin_panel.php?wrk=ok');
            exit();
        } else {
            header('Location: admin_panel.php?wrk=no');
            exit();
        }
    }
}
?>
<!-- edit election -->
 <?php 
 if(isset($_POST['edit_submit'])){
    $e_id  = $_POST['election_id'];
    $edit_title  = $_POST['edit_title'];
    $edit_desc   = $_POST['edit_description'];
    $edit_seat   = $_POST['edit_seats'];
    $edit_create = $_POST['edit_create_time'];
    $edit_end    = $_POST['edit_end_time'];

    $edit_createtime = date('Y-m-d H:i:s', strtotime($edit_create));
    $edit_endtime    = date('Y-m-d H:i:s', strtotime($edit_end));

    if(strtotime($edit_create) && strtotime($edit_end)){
        $update_election = $connection->prepare('UPDATE `elections` SET `election_title` = ? , `election_desc` = ? , `election_seats` = ? , `election_start` = ? , `election_end` = ?
        WHERE `election_id` = ?');
        $update_election->bind_param('ssissi',$edit_title,$edit_desc,$edit_seat,$edit_createtime,$edit_endtime,$e_id);
        if ($update_election->execute()) {
            header('Location:election.php?upd=ok');
        } else {
            header('Location:election.php?err=invalid');
        }
        exit();
    }

 }
 ?>

<!-- delete election -->
 <?php 
 if(isset($_GET['del'])){
    $election_id = $_GET['del'];
    $del_query = "DELETE FROM elections WHERE election_id = '$election_id'";
    $del_execution = mysqli_query($connection,$del_query);
    if($del_execution){
        header('location:election.php?del=ok');
    }else{
        header('location:election.php?del=err');
    }
    exit();
 }
 ?>
 <!-- candicates data insertion -->
 <?php 
if (isset($_POST['apply'])) {
    $mail = $_SESSION['user_mail'];
    $pass = $_SESSION['user_pass'];

    $users = $connection->prepare("SELECT * FROM `users` WHERE `user_mail` = ? AND `user_pass` = ?");
    $users->bind_param("ss", $mail, $pass);
    $users->execute();
    $execute_users = $users->get_result();

    if ($execute_users->num_rows > 0) {
        $fetch_users = $execute_users->fetch_assoc();
        $user_id = $fetch_users['user_id'];
        $election_id = $_POST['election_id'];

        $users_check = $connection->prepare("SELECT * FROM `candidates` WHERE `user_id` = ? AND `election_id` = ?");
        $users_check->bind_param("ii", $user_id, $election_id);
        $users_check->execute();
        $check_execute = $users_check->get_result();

        if ($check_execute->num_rows > 0) {
            header('location:user_panel.php?twice=ys');
            exit();
        } else {
            $f_name = $_POST['cand_first_name'];
            $n_name = $_POST['cand_last_name'];
            $motive = $_POST['description'];

            $candidate_insert = $connection->prepare("INSERT INTO `candidates`(`candidate_name`,`candidate_lastname`,`candicate_motive`,`election_id`,`user_id`) VALUES(?,?,?,?,?)");
            $candidate_insert->bind_param("sssii", $f_name, $n_name, $motive, $election_id, $user_id);

            if ($candidate_insert->execute()) {
                header('location:user_panel.php?cand=ys');
            } else {
                header('location:user_panel.php?cand=err');
            }
            exit();
        }
    }
}
?>
<!-- accept request from candidate -->
 <?php  
 if(isset($_GET['acc'])){
    $candidate_id = $_GET['acc'];
    $accept = "accepted";
    if(is_numeric($_GET['acc'])){
        $update_req = $connection->prepare("UPDATE `candidates`
                      SET candidate_req = ?
                      WHERE candidate_id = ?");
        $update_req->bind_param('si',$accept , $candidate_id);  
        if($update_req->execute()){
            header('location:cadidates.php?req=acc');
        }else{
            header('location:cadidates.php?req=err');
        }   
        exit();   
    }else{
        header('location:cadidates.php?req=err');
        exit();
    }
 }
 ?>
 <!-- decline request from candidate -->
 <?php  
 if(isset($_GET['dec'])){
    $candidate_id = $_GET['dec'];
    $decline = "declined";
    if(is_numeric($_GET['dec'])){
        $update_req = $connection->prepare("UPDATE `candidates`
                      SET candidate_req = ?
                      WHERE candidate_id = ?");
        $update_req->bind_param('si',$decline , $candidate_id);  
        if($update_req->execute()){
            header('location:cadidates.php?req=dec');
        }else{
            header('location:cadidates.php?req=err');
        } 
        exit();    
    }else{
        header('location:cadidates.php?req=err');
        exit();
    }
 }
 ?>
 <!-- insert votes -->
 <?php 

if (isset($_POST['vote_submit'])) {

    $candidate_id = $_POST['candidate_id'];
    $voteuser_id = $_POST['user_id'];

    if (!is_numeric($candidate_id) && !is_numeric($voteuser_id)){
        header('location:vote_cand.php?err=invalid_id');
        exit();
    }
    $select_votes = $connection->prepare('SELECT * FROM `votes` WHERE `candidate_id` = ? AND `user_id` = ? ');
    $select_votes->bind_param('ii',$candidate_id,$voteuser_id);
    $select_votes->execute();
    $get_votes = $select_votes->get_result();
    if($get_votes->num_rows > 0){
        header('location:vote_cand.php?double=vote');
        exit();
    }else{
    $insert_vote = $connection->prepare("INSERT INTO `votes` (`user_id`,`candidate_id`) VALUES (?,?)");
    $insert_vote->bind_param('si',$voteuser_id, $candidate_id);

    if ($insert_vote->execute()) {
        header('location:vote_cand.php?vt=dn');
    } else {
        error_log("Vote insert error: " . $insert_vote->error);
        header('location:vote_cand.php?err=ys');
    }

    exit();
}
}
?>

 