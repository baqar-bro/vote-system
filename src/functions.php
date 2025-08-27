<!-- current time display -->
 <?php
function datetime(){
    date_default_timezone_set('Asia/Karachi');
    echo (new DateTime())->format('Y-m-d h:i:s A');
}
?>
<!--time compare  -->
  <?php

    function electionstatus($startime, $endtime , $election_id) {
        $current = new DateTime();
        $start   = new DateTime($startime);
        $end     = new DateTime($endtime);

        if ($current < $start) {?>
            <a href="cand_apply.php?cand=<?php echo $election_id; ?>" class="apply-btn">Apply</a>
      <?php  } elseif ($current > $end) {
            echo '<div class="text-red-600">ENDED</div>';
        } else { 
            echo '<div class="text-blue-600">ONGOING</div>';
         } 
    }

  ?>
  <!-- candidate time handle -->
  <?php

function electionsCandidate($startime, $endtime , $election_id) {
    $current = new DateTime();
    $start   = new DateTime($startime);
    $end     = new DateTime($endtime);

    if ($current < $start) {
        echo '<div class="text-blue-600 capitalize">candidates selection</div>';
    } elseif ($current > $end) {
        echo '<div class="text-red-600">ENDED</div>';
    } else { ?>
         <div class="flex flex-col gap-3">
         <a href="vote_cand.php?cad=<?php echo $election_id; ?>" class="apply-btn">vote candidates</a>
         <a href="see_votes.php?cad=<?php echo $election_id; ?>" class="apply-btn">see votes</a>
         </div>
   <?php } 
}

?>