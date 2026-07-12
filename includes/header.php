<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<div class="top-header">

    <div class="left">

        <h4>🚗 SMART PARKING SYSTEM</h4>

    </div>

    <div class="right">

        <span id="clock"></span>

        <span class="user">

            👤 <?php echo $_SESSION['fullname']; ?>

        </span>

    </div>

</div>