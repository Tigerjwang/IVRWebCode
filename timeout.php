<?php
//timeout code

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 900)) {
    // last request was more than 15 minutes ago
	logAttempt($_SESSION['MM_Username'], 'Timeout', $_SERVER['REMOTE_ADDR'], $_SERVER['REMOTE_HOST']);
    session_unset();     // unset $_SESSION variable for the run-time 
    session_destroy();   // destroy session data in storage
	header("Location: ". "login.php"); 
  	exit;

}
$_SESSION['LAST_ACTIVITY'] = time(); // update last activity time stamp



?>