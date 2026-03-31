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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE symagorx_users SET user_fullName=%s, user_level=%s, user_email=%s, user_phone=%s, owner=%s, created_date=%s WHERE user_number=%s",
                       GetSQLValueString($_POST['user_fullName'], "text"),
                       GetSQLValueString($_POST['user_level'], "int"),
                       GetSQLValueString($_POST['user_email'], "text"),
                       GetSQLValueString($_POST['user_phone'], "text"),
                       GetSQLValueString($_POST['owner'], "text"),
                       GetSQLValueString($_POST['created_date'], "date"),
                       GetSQLValueString($_POST['user_number'], "int"));

  mysql_select_db($database_symagoRx, $symagoRx);
  $Result1 = mysql_query($updateSQL, $symagoRx) or die(mysql_error());

  $updateGoTo = "confirmation.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$colname_rsAccount = "0";
if (isset($_GET['userNumber'])) {
  $colname_rsAccount = $_GET['userNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsAccount = sprintf("SELECT * FROM symagorx_users WHERE user_number = %s", GetSQLValueString($colname_rsAccount, "int"));
$rsAccount = mysql_query($query_rsAccount, $symagoRx) or die(mysql_error());
$row_rsAccount = mysql_fetch_assoc($rsAccount);
$totalRows_rsAccount = mysql_num_rows($rsAccount);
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
<link href="SpryAssets/SpryTooltip.css" rel="stylesheet" type="text/css" />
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
			<h1 class="title">update web account</h1>
			<div class="entry">
			  <p>You can modify the web user accounts information here.</p>
			</div>
			<div class="meta">
              <form action="<?php echo $editFormAction; ?>" method="post" id="form1">
                <table width="80%" align="center">
                  <tr valign="baseline">
                    <th align="right">Full Name:</th>
                    <td><span id="sprytextfield1">
                    <input type="text" name="user_fullName" value="<?php echo htmlentities($row_rsAccount['user_fullName'], ENT_COMPAT, 'utf-8'); ?>" size="32" />
                     <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMinCharsMsg">5-75 Characters.</span><span class="textfieldMaxCharsMsg">5-75 Characters.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Level:</th>
                    <td><select name="user_level">
                      <option value="4" <?php if (!(strcmp(4, htmlentities($row_rsAccount['user_level'], ENT_COMPAT, 'utf-8')))) {echo "selected=\"selected\"";} ?>>User</option>
                      <option value="3" <?php if (!(strcmp(3, htmlentities($row_rsAccount['user_level'], ENT_COMPAT, 'utf-8')))) {echo "selected=\"selected\"";} ?>>Manager</option>
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsAccount['user_level'], ENT_COMPAT, 'utf-8')))) {echo "selected=\"selected\"";} ?>>Admin</option>
</select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Email:</th>
                    <td><span id="sprytextfield2">
                    <input type="text" name="user_email" value="<?php echo htmlentities($row_rsAccount['user_email'], ENT_COMPAT, 'utf-8'); ?>" size="32" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Invalid Format.</span><span class="textfieldMaxCharsMsg">80 Characters Max.</span></span> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Phone:</th>
                    <td><span id="sprytextfield3">
                    <input type="text" name="user_phone" value="<?php echo htmlentities($row_rsAccount['user_phone'], ENT_COMPAT, 'utf-8'); ?>" size="10" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Invalid Format.</span><span class="textfieldMaxCharsMsg">10 Characters Max.</span></span> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Web Username:</th>
                    <td><?php echo $row_rsAccount['web_username']; ?> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Web Password:</th>
                    <td><a href="changeAccountPassword.php?userNumber=<?php echo $row_rsAccount['user_number']; ?>">CHANGE</a> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger6" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Account is 
                    <?php 
						if($row_rsAccount['user_status'] == 'Disabled')
							{
							?>
								Disabled</th><td><a href="enableAccount.php?userNumber=<?php echo $row_rsAccount['user_number']; ?>" onclick="return confirm('Are you sure you want to enable this user account?')">ENABLE</a> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger7" /></td>
                    <?php	
							}
						elseif($row_rsAccount['user_status'] == 'Locked')
							{
							?>
								Locked</th><td><a href="enableAccount.php?userNumber=<?php echo $row_rsAccount['user_number']; ?>" onclick="return confirm('Are you sure you want to unlock this user account?')">UNLOCK</a> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger7" /></td>
                    <?php
							}
						else
							{
							?>
								Active</th><td><a href="disableAccount.php?userNumber=<?php echo $row_rsAccount['user_number']; ?>" onclick="return confirm('Are you sure you want to disable this user account?')">DISABLE</a> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger7" /></td>
                    <?php
							}?>
                    
                    
                  </tr>
                </table>
                <input type="hidden" name="owner" value="<?php echo htmlentities($row_rsAccount['owner'], ENT_COMPAT, 'utf-8'); ?>" />
                <input type="hidden" name="created_date" value="<?php echo htmlentities($row_rsAccount['created_date'], ENT_COMPAT, 'utf-8'); ?>" />
                <input type="hidden" name="MM_update" value="form1" />
                <input type="hidden" name="user_number" value="<?php echo $row_rsAccount['user_number']; ?>" />
                <br /><center>
                  
                    <input type="submit" value="Update record" />
                  
                  
                </center>
                
              </form><br />
              <form id="form2" method="post" action="deleteAccount.php?userNumber=<?php echo $row_rsAccount['user_number']; ?>">
                <center><input type="submit" onclick="return confirm('Are you sure you want to delete this user account?')" name="delete" id="delete" value="Delete Account" /></center>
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
<div class="tooltipContent" id="sprytooltip7">Change the status of the account.</div>
<div class="tooltipContent" id="sprytooltip6">Change the password of the account.</div>
<div class="tooltipContent" id="sprytooltip5">Web username of account holder.</div>
<div class="tooltipContent" id="sprytooltip4">Phone number of account holder.</div>
<div class="tooltipContent" id="sprytooltip3">Email address of account holder.</div>
<div class="tooltipContent" id="sprytooltip2">Level of account<br />
User has access to reports<br />Admin has access to everything.</div>
<div class="tooltipContent" id="sprytooltip1">Full Name of the acouunt holder.</div>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {minChars:5, maxChars:75});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "email", {maxChars:80});
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3", "integer", {maxChars:10, isRequired:false});
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger1");
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger2");
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger3");
var sprytooltip4 = new Spry.Widget.Tooltip("sprytooltip4", "#sprytrigger4");
var sprytooltip5 = new Spry.Widget.Tooltip("sprytooltip5", "#sprytrigger5");
var sprytooltip6 = new Spry.Widget.Tooltip("sprytooltip6", "#sprytrigger6");
var sprytooltip7 = new Spry.Widget.Tooltip("sprytooltip7", "#sprytrigger7");
</script>
</body>
</html>
<?php
mysql_free_result($rsAccount);
?>
