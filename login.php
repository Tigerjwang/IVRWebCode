<?php require_once('Connections/symagoRx.php'); ?>
<?php require_once('logAttempt.php'); ?>
<?php session_destroy(); ?>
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
?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($_GET['accesscheck'])) {
  $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}

if (isset($_POST['user'])) {
  $loginUsername=$_POST['user'];
  $password=$_POST['pass'];
  $MM_fldUserAuthorization = "user_level";
  $MM_redirectLoginSuccess = "index.php";
  $MM_redirectLoginFailed = "login.php";
  $MM_redirecttoReferrer = false;
  mysql_select_db($database_symagoRx, $symagoRx);
  	
  $LoginRS__query=sprintf("SELECT web_username, web_password, user_level FROM symagorx_users WHERE web_username=%s AND web_password=SHA2(%s, 256) AND user_status IN ('Active', 'Temp', 'Expired')",
  GetSQLValueString($loginUsername, "text"), GetSQLValueString($password, "text")); 

  $LoginRS = mysql_query($LoginRS__query, $symagoRx) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);
  if ($loginFoundUser) {
    
	$loginStrGroup  = mysql_result($LoginRS,0,'user_level');
    
	if (PHP_VERSION >= 5.1) {session_regenerate_id(true);} else {session_regenerate_id();}
    //declare two session variables and assign them
    $_SESSION['MM_Username'] = $loginUsername;
    $_SESSION['MM_UserGroup'] = $loginStrGroup;
	
	logAttempt($loginUsername, 'Login', $_SERVER['REMOTE_ADDR'], $_SERVER['REMOTE_HOST']);	      

    if (isset($_SESSION['PrevUrl']) && false) {
      $MM_redirectLoginSuccess = $_SESSION['PrevUrl'];	
    }
    header("Location: " . $MM_redirectLoginSuccess );
  }
  else {
	logAttempt($loginUsername, 'Failure', $_SERVER['REMOTE_ADDR'], $_SERVER['REMOTE_HOST']);  	
    header("Location: ". $MM_redirectLoginFailed );
  }
}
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
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<script language='JavaScript'>
function setTheFocus()
{
	form1.user.focus();	
}
</script>
</head>
<body onload="setTheFocus();">
<!-- start header -->
<div id="header"><img src="images/symago_web_logo.jpg" alt="" width="400" height="75" /></div>
<!-- end header -->
<!-- start page -->
<div id="page">
	<!-- start content -->
  <div id="content">
		<div class="post">
			<h1>Welcome to the <span class= "upper">Symago SymRx</span> system</h1>
			<div class="entry">
			  <p>Please Login to access your system. Thank you.</p>
		  </div>
			<div class="meta">
			  <p class="links"><a href="mailto:support@symago.com" class="comments">Contact Support</a></p>
		  </div>
	</div>
		<div class="post">
			<h2 class="title">warning : this is a private computer system</h2>
			<div class="entry">
			  <p>This computer system including all related equipment, network devices (specifically including Internet access), are provided only for authorized use. All computer systems may be monitored for all lawful purposes, including to ensure that their use is authorized, for management of the system, to facilitate protection against unauthorized access, and to verify security procedures, survivability and operational security. Monitoring includes active attacks by authorized personnel and their entities to test or verify the security of the system. During monitoring, information may be examined, recorded, copied and used for authorized purposes. All information including personal information, placed on or sent over this system may be monitored. Uses of this system, authorized or unauthorized, constitutes consent to monitoring of this system. Unauthorized use may subject you to criminal prosecution. Evidence of any such unauthorized use collected during monitoring may be used for administrative, criminal or other adverse action. Use of this system constitutes consent to monitoring for these purposes.</p>
			</div>
			<div class="meta">
			  <p class="links"><a href="http://www.symago.com" target="new" class="more">Symago LLC</a></p>
			</div>
		</div>
  </div>
	<!-- end content -->
	<!-- start sidebar -->
	<div id="sidebar">
	  <ul>
			
			<ul>
				  
		      <ul>
				      
		        <ul>
		          <li>
		            <h2><b>login</b></h2>
		            <form ACTION="<?php echo $loginFormAction; ?>" id="form1" method="POST">
		              <p>
		                <label for="user"></label>
		                <span id="sprytextfield1">
		                <input type="text" name="user" id="user" />
		                <span class="textfieldRequiredMsg"></span></span></p>
		              <p>
		                <label for="pass"></label>
		                <span id="sprytextfield2">
		                <input type="password" name="pass" id="pass" />
		                <span class="textfieldRequiredMsg"></span></span></p>
			                
		              <p>
                        <input type="submit" value="Login" />
                      </p>
                    </form>
		          </li>
		        </ul>
		        <a href="forgotUsername.php">forgot username</a><br />
		        <a href="forgotPassword.php">forgot password</a>
              </ul>
		</ul>
</ul>
  </div>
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
<script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {hint:"username"});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2");
</script>
</body>
</html>
