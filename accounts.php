<?php require_once('Connections/symagoRx.php'); ?>
<?php require_once('logAttempt.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1,2";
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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO symagorx_users (user_level, user_fullName, user_email, user_phone, web_username, web_password, pass_updated, owner, created_date) VALUES (%s, %s, %s, %s, %s, SHA2(%s, 256), %s, %s, %s)",
                       GetSQLValueString($_POST['user_level'], "int"),
                       GetSQLValueString($_POST['user_fullName'], "text"),
                       GetSQLValueString($_POST['user_email'], "text"),
                       GetSQLValueString($_POST['user_phone'], "text"),
                       GetSQLValueString($_POST['web_username'], "text"),
                       GetSQLValueString($_POST['web_password'], "text"),
                       GetSQLValueString($_POST['created_date'], "date"),
                       GetSQLValueString($_POST['owner'], "text"),
                       GetSQLValueString($_POST['created_date'], "date"));

  mysql_select_db($database_symagoRx, $symagoRx);
  $Result1 = mysql_query($insertSQL, $symagoRx) or die(mysql_error());
  
	$__webUser = $_POST['web_username']; 
	$__webIP = $_SERVER['REMOTE_ADDR'];
  	$query_sqlAttemptManual = "INSERT INTO symagorx_login_attempts SET web_username = '$__webUser', attempt_status = 'Login', host_ip = '$__webIP', host_name = 'Account Created';";
	//executing query
	$resultAttemptManual = mysql_query($query_sqlAttemptManual, $symagoRx) or die (mysql_error());

  $insertGoTo = "confirmation.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsAccounts = "SELECT symagorx_users.user_status, symagorx_users.modified_date, symagorx_users.user_fullName, symagorx_users.user_number      , symagorx_users.user_level      , symagorx_users.web_username      , symagorx_login_attempts.host_ip      , symagorx_login_attempts.host_name      , symagorx_login_attempts.attempt_date   FROM symagorx_users  INNER    JOIN ( SELECT web_username               , MAX(attempt_date) AS latest FROM symagorx_login_attempts WHERE attempt_status = 'Login' GROUP BY web_username ) AS x     ON x.web_username = symagorx_users.web_username INNER   JOIN symagorx_login_attempts     ON symagorx_login_attempts.web_username = x.web_username    AND symagorx_login_attempts.attempt_date = x.latest  WHERE symagorx_users.user_level <> 2";
$rsAccounts = mysql_query($query_rsAccounts, $symagoRx) or die(mysql_error());
$row_rsAccounts = mysql_fetch_assoc($rsAccounts);
$totalRows_rsAccounts = mysql_num_rows($rsAccounts);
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
			<h1 class="title">web accounts</h1>
			<div class="entry">
			  <p>You can add, edit, or delete web accounts below.</p>
			</div>
			<div class="meta">
              <table width="100%" border="0" align="center">
                <tr>
                  <th>Full Name <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger8" /></th>
                  <th>Status <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger11" /></th>
                  <th>Level <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger9" /></th>
                  <th>Last Login <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger12" /></th>
                  <th>Last Modified <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger10" /></th>
                </tr>
                <?php do { ?>
                  <tr>
                    <td align="center"><a href="updateAccount.php?userNumber=<?php echo $row_rsAccounts['user_number']; ?>"><?php echo $row_rsAccounts['user_fullName']; ?></a></td>
                    <td align="center"><?php 
						if($row_rsAccounts['user_status'] == 'Disabled')
							{
								echo 'Disabled';	
							}
						elseif($row_rsAccounts['user_status'] == 'Locked')
							{
								echo "Locked";	
							}
						else
							{
								echo "Active";	
							}?></td>
                    <td align="center"><?php if($row_rsAccounts['user_level'] == 4)
					{
						echo 'User';
					}
					elseif($row_rsAccounts['user_level'] == 3)
					{
						echo 'Manager';
					}
					else
					{
						echo 'Admin';	
					}?></td>
                    <td align="center"><?php echo $row_rsAccounts['attempt_date']; ?></td>
                    <td align="center"><?php echo $row_rsAccounts['modified_date']; ?></td>
                  </tr>
                  <?php } while ($row_rsAccounts = mysql_fetch_assoc($rsAccounts)); ?>
              </table>
              <p>&nbsp;</p>
              <p>&nbsp;</p>
              <form action="<?php echo $editFormAction; ?>" method="post" id="form1">
                <table width="70%" align="center">
                  <tr valign="baseline">
                    <th align="right">Full Name:</th>
                    <td><span id="sprytextfield1">
                    <input type="text" name="user_fullName" value="" size="32" />
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" />                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMinCharsMsg">5-75 Characters.</span><span class="textfieldMaxCharsMsg">5-75 Characters.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Level:</th>
                    <td><select name="user_level">
                      <option value="4" <?php if (!(strcmp(4, ""))) {echo "SELECTED";} ?>>User</option>
                      <option value="3" <?php if (!(strcmp(3, ""))) {echo "SELECTED";} ?>>Manager</option>
                      <option value="1" <?php if (!(strcmp(1, ""))) {echo "SELECTED";} ?>>Admin</option>
                    </select> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Email:</th>
                    <td><span id="sprytextfield2">
                    <input type="text" name="user_email" value="" size="32" />
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" />                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Invalid Format.</span><span class="textfieldMaxCharsMsg">80 Characters Max.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Phone:</th>
                    <td><span id="sprytextfield3">
                    <input type="text" name="user_phone" value="" size="10" />
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" />                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMaxCharsMsg">10 characters Max.</span><span class="textfieldInvalidFormatMsg">Invalid Format.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Web Username:</th>
                    <td><span id="sprytextfield4">
                    <input type="text" name="web_username" value="" size="32" />
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" />                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMaxCharsMsg">20 Characters Max.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Web Password:</th>
                    <td><span id="sprypassword1">
                    <input type="password" name="web_password" id="web_password" value="" size="32" />
                    <span class="passwordRequiredMsg">Required.</span><span class="passwordInvalidStrengthMsg">Weak Password.</span><span class="passwordMinCharsMsg">8-20 Characters.</span><span class="passwordMaxCharsMsg">8-20 Characters.</span></span> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger6" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Verify Password:</th>
                    <td><span id="spryconfirm1">
                      <label for="password1"></label>
                      <input name="password1" type="password" id="password1" size="32" />
                    <span class="confirmRequiredMsg">Required.</span><span class="confirmInvalidMsg">No Match.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger7" /></td>
                  </tr>
                </table>
                <input type="hidden" name="owner" value="<?php echo $_SESSION['MM_Username'];  ?>" />
                <input type="hidden" name="created_date" value="<?php echo date('Y-m-d H:i:s');  ?>" />
                <input type="hidden" name="MM_insert" value="form1" />
                <br /><center><input type="submit" value="Create Account" /></center>
              </form>
              <p>&nbsp;</p>
            </div>
		</div>
		
	</div>
	<!-- end content -->
	<!-- start sidebar -->
  <?php require 'sidebar.php';?>
	<!-- end sidebar -->
	<div style="clear: both;">&nbsp;</div>
</div>
<div class="tooltipContent" id="sprytooltip12">Identifies the last date and time that <br />the account holder logged into the website.</div>
<div class="tooltipContent" id="sprytooltip11">Identifies the current state of the account.</div>
<div class="tooltipContent" id="sprytooltip10">Date and Time this account<br />was last modified.</div>
<div class="tooltipContent" id="sprytooltip9">User access for reports only<br />Manager has access for everything except Accounts<br />Admin has access for full control.</div>
<div class="tooltipContent" id="sprytooltip8">The first and last name of the account holder.</div>
<div class="tooltipContent" id="sprytooltip7">You must re-enter the password before submiting.</div>
<div class="tooltipContent" id="sprytooltip6">The website password of the account holder.</div>
<div class="tooltipContent" id="sprytooltip5">The website username of the account holder.</div>
<div class="tooltipContent" id="sprytooltip4">The phone number of the account holder.</div>
<div class="tooltipContent" id="sprytooltip3">The email address of the account holder.</div>
<div class="tooltipContent" id="sprytooltip2">User access for reports only, or Admin access for full control.</div>
<div class="tooltipContent" id="sprytooltip1">The first and last name of the account holder.</div>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<script type="text/javascript">
var sprypassword1 = new Spry.Widget.ValidationPassword("sprypassword1", {minAlphaChars:5, minNumbers:2, minUpperAlphaChars:1, minSpecialChars:1, minChars:8, maxChars:20});
var spryconfirm1 = new Spry.Widget.ValidationConfirm("spryconfirm1", "web_password");
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {minChars:5, maxChars:75});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "email", {maxChars:80});
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3", "integer", {maxChars:10});
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4", "none", {maxChars:20});
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger1");
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger2");
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger3");
var sprytooltip4 = new Spry.Widget.Tooltip("sprytooltip4", "#sprytrigger4");
var sprytooltip5 = new Spry.Widget.Tooltip("sprytooltip5", "#sprytrigger5");
var sprytooltip6 = new Spry.Widget.Tooltip("sprytooltip6", "#sprytrigger6");
var sprytooltip7 = new Spry.Widget.Tooltip("sprytooltip7", "#sprytrigger7");
var sprytooltip8 = new Spry.Widget.Tooltip("sprytooltip8", "#sprytrigger8");
var sprytooltip9 = new Spry.Widget.Tooltip("sprytooltip9", "#sprytrigger9");
var sprytooltip10 = new Spry.Widget.Tooltip("sprytooltip10", "#sprytrigger10");
var sprytooltip11 = new Spry.Widget.Tooltip("sprytooltip11", "#sprytrigger11");
var sprytooltip12 = new Spry.Widget.Tooltip("sprytooltip12", "#sprytrigger12");
</script>
</body>
</html>
<?php
mysql_free_result($rsAccounts);
?>
