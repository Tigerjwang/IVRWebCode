<?php require_once('Connections/symagoRx.php'); ?>
<?php require_once('logAttempt.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1,2,3,4";
$MM_donotCheckaccess = "false";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "unauthorized.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
  $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>
<?php require_once('timeout.php'); ?>
<?php 
//$oldPass = $_POST['oldPass']; 
//$newPass1 = $_POST['newPass1']; 
//$newPass2 = $_POST['newPass2']; 
$userNumber = $_GET['userNumber'];
$webUser = $_SESSION['MM_Username'];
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

$colname_rsAccountInfo = "-1";
if (isset($userNumber)) {
  $colname_rsAccountInfo = $userNumber;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsAccountInfo = sprintf("SELECT user_email FROM symagorx_users WHERE user_number = %s", GetSQLValueString($colname_rsAccountInfo, "int"));
$rsAccountInfo = mysql_query($query_rsAccountInfo, $symagoRx) or die(mysql_error());
$row_rsAccountInfo = mysql_fetch_assoc($rsAccountInfo);
$totalRows_rsAccountInfo = mysql_num_rows($rsAccountInfo);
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
  <?php require 'menu.php';?>
</div>
<!-- end header -->
<!-- start page -->
<div id="page">
	<!-- start content -->
	<div id="content">
		<div class="post">
			<h1 class="title">confirmation</h1>
			<div class="entry">
				<p>&nbsp;<?php 
			  if ($totalRows_rsAccountInfo > 0)
			  {
				  if ($userNumber != '')
				  	{
					$tempPassword = chr( mt_rand( 97 ,122 ) ) .substr( md5( time( ) ) ,1 );
					mysql_select_db($database_symagoRx, $symagoRx);	
					$query_sql4 = "UPDATE symagorx_users SET user_status = 'Temp', pass_updated = now(), web_password = SHA1('$tempPassword'), owner = '$webUser' WHERE user_number = $userNumber;";
					//echo $query_sql4;
					$result4 = mysql_query($query_sql4, $symagoRx) or die (mysql_error());	
					if(!$result4)
						{
						echo "The account update failed!";
						}
					else
						{
			  			echo "The account has been successfully enabled!  Temp Password : ".$tempPassword;
						//send email
			  			$mailMessage = "Symago symRx IVR Account Activity Detected.\r\n\r\n";
			  			$mailMessage = $mailMessage.
			  				 "User : ADMIN"."\r\n".
							 "Action : Account Enabled"."\r\n".
							 "Date & Time : ".$currentDate."\r\n".
							 "Computer IP : ".$compName."\r\n".
							 "Temp Password : ".$tempPassword."\r\n";
			  			$mailDisclaimer = "\r\n\r\n\r\n\r\n\r\n\r\n\r\nThis email and any files transmitted with it are confidential and intended solely for the use of the individual or entity to whom they are addressed. If you have received this email in error, please notify the system manager. This message contains confidential information and is intended only for the individual named. If you are not the named addressee, you should not disseminate, distribute or copy this email. Please notify the sender immediately by email if you have received this email by mistake and delete this email from your system. If you are not the intended recipient, you are notified that disclosing, copying, distributing or taking any action in reliance on the contents of this information is strictly prohibited.";
			  			$mailMessage = $mailMessage.$mailDisclaimer;
			  			$mailSubject = "Symago Pharmacy IVR User Account Activity Report";
			  			$mailTo = $row_rsAccountInfo['user_email'];
			  			$mailHeaders = "From: support@symago.com"; 
			  			mail($mailTo, $mailSubject, $mailMessage, $mailHeaders);
						
						}
					}
			  }
			  else
			  {
			  	echo "The Account could not be enabled!";
			  }
              
?>
			                  </p>
			</div>
			<div class="meta">
				
			</div>
		</div>
		
	</div>
	<!-- end content -->
	<!-- start sidebar -->
  <?php require 'sidebar.php';?>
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
mysql_free_result($rsAccountInfo);
?>
