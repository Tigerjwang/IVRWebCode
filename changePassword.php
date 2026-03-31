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
<link href="SpryAssets/SpryValidationPassword.css" rel="stylesheet" type="text/css" />
<link href="SpryAssets/SpryValidationConfirm.css" rel="stylesheet" type="text/css" />
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
<link href="SpryAssets/SpryTooltip.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryValidationPassword.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationConfirm.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<script src="SpryAssets/SpryTooltip.js" type="text/javascript"></script>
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
			<h1 class="title">change your password</h1>
			<div class="entry">
			  <p>In order to securely change your password, you must first enter your existing password as well as enter your new password twice. Thank you.</p>
			</div>
			<div class="meta"><form action="updatePassword.php" method="post">
			  <center><table width="80%" border="0">
			    <tr>
			      <th width="35%" align="right">Old Password:</th>
			      <td><label for="oldPass"></label>
			        <span id="sprytextfield1">
			        <input type="password" name="oldPass" id="oldPass" />
		          <span class="textfieldRequiredMsg">Required.</span></span>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></td>
		        </tr>
			    <tr>
			      <th width="35%" align="right">New Password:</th>
			      <td><span id="sprypassword1">
                  <label for="newPass1"></label>
                    <input type="password" name="newPass1" id="newPass1" />
                <span class="passwordRequiredMsg">Required.</span><span class="passwordInvalidStrengthMsg">Weak Password.</span><span class="passwordMinCharsMsg">8-20 Characters.</span><span class="passwordMaxCharsMsg">8-20 Characters.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></tr>
			    <tr>
			      <th width="35%" align="right">Re-Enter Password:</th>
			      <td><span id="spryconfirm1">
		          <label for="newPass2"></label>
			        <input type="password" name="newPass2" id="newPass2" />
	            <span class="confirmRequiredMsg">Required.</span><span class="confirmInvalidMsg">Don't Match.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></tr>
		      </table></center>
			  <p><br />
			    <center><input type="submit" name="button" id="button" value="Update Password" /></center>
			  </p>
				</form>
			</div>
		</div>
		
	</div>
	<!-- end content -->
	<!-- start sidebar -->
  <?php require 'sidebar.php';?>
	<!-- end sidebar -->
	<div style="clear: both;">&nbsp;</div>
</div>
<div class="tooltipContent" id="sprytooltip3">Please re-type the same new password.</div>
<div class="tooltipContent" id="sprytooltip2">Type your new password here to <br />
Your password must be between 8-20 characters long<br />Must contain at least one Capital letter, 2 digits, <br />and 1 special character.</div>
<div class="tooltipContent" id="sprytooltip1">Type your old password here to <br />
confirm your identity.</div>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<script type="text/javascript">
var sprypassword1 = new Spry.Widget.ValidationPassword("sprypassword1", {minAlphaChars:5, minNumbers:2, minUpperAlphaChars:1, minSpecialChars:1, minChars:8, maxChars:20});
var spryconfirm1 = new Spry.Widget.ValidationConfirm("spryconfirm1", "newPass1");
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1");
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger1");
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger2");
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger3");
</script>
</body>
</html>
