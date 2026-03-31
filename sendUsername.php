<?php require_once('Connections/symagoRx.php'); ?>
<?php require_once('logAttempt.php'); ?>
<?php 
$currentDate = date('m-d-Y H:i:s');
$compName = $_SERVER['REMOTE_ADDR'];
?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

$colname_rsUsername = "-1";
if (isset($_POST['emailAddress'])) {
  $colname_rsUsername = $_POST['emailAddress'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsUsername = sprintf("SELECT user_email, web_username FROM symagorx_users WHERE user_email = %s", GetSQLValueString($colname_rsUsername, "text"));
$rsUsername = mysql_query($query_rsUsername, $symagoRx) or die(mysql_error());
$row_rsUsername = mysql_fetch_assoc($rsUsername);
$totalRows_rsUsername = mysql_num_rows($rsUsername);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link href="favicon.ico" rel="shortucut icon" />
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<?php 
require_once('title.php');
?>
<meta name="keywords" content="" />
<meta name="description" content="" />
<link href="default.css" rel="stylesheet" type="text/css" />
</head>
<body>
<!-- start header -->
<div id="header">
	<div id="logo">
	  <h1><a href="index.php"><sup></sup></a><a href="index.php"><img src="images/symago_web_logo.jpg" alt="" width="400" height="75" /></a></h1>
		
	</div>
  
</div>
<!-- end header -->
<!-- start page -->
<div id="page">
	<!-- start content -->
	<div id="content">
		<div class="post">
			<h1 class="title">username request</h1>
			<div class="entry">
            <?php
			if($totalRows_rsUsername > 0)
			{
				//EMAIL LOGIC HERE
				//IF SUCCESSFUL ALERT USER
				//IF UNSUCCESSFUL ALERT USER
				//send email
			  	$mailMessage = "Symago SymRx Account Activity Detected.\r\n\r\n";
			  	$mailMessage = $mailMessage.
			  	"User : System"."\r\n".
				"Action : Username Inquiry"."\r\n".
				"Date & Time : ".$currentDate."\r\n".
				"Computer IP : ".$compName."\r\n"."\r\n".
				"Username : ".$row_rsUsername['web_username']."\r\n";
			  	$mailDisclaimer = "\r\n\r\n\r\n\r\n\r\n\r\n\r\nThis email and any files transmitted with it are confidential and intended solely for the use of the individual or entity to whom they are addressed. If you have received this email in error, please notify the system manager. This message contains confidential information and is intended only for the individual named. If you are not the named addressee, you should not disseminate, distribute or copy this email. Please notify the sender immediately by email if you have received this email by mistake and delete this email from your system. If you are not the intended recipient, you are notified that disclosing, copying, distributing or taking any action in reliance on the contents of this information is strictly prohibited.";
			  	$mailMessage = $mailMessage.$mailDisclaimer;
			  	$mailSubject = "Symago SymRx Account Activity Report";
			  	$mailTo = $row_rsUsername['user_email'];
				$mailHeaders = "From: support@symago.com"; 
			  	mail($mailTo, $mailSubject, $mailMessage, $mailHeaders);
				echo "<p>The username has been sent to the following email address : ".$row_rsUsername['user_email']."</p>";
            }
            else
            {
				echo "<p>If the email exists in the system, it will send an email containing the username.  Thank you.</p>";            
            }
                
            ?>
			</div>
			<div class="meta">
				
			</div>
		</div>
		
	</div>
	<!-- end content -->
	<!-- start sidebar -->
  
	<!-- end sidebar -->
  <div style="clear: both;">&nbsp;</div>
</div>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
</body>
</html>
<?php
mysql_free_result($rsUsername);
?>
