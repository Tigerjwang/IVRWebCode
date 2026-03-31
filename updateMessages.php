<?php require_once('Connections/symagoRx.php'); ?>
<?php require_once('logAttempt.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1,2,3";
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
  $updateSQL = sprintf("UPDATE symagorx_special_messages SET msg_2001=%s, msg_2002=%s, msg_2003=%s, msg_2004=%s, msg_2005=%s, owner=%s WHERE pharmacy_number=%s",
                       GetSQLValueString($_POST['msg_2001'], "int"),
                       GetSQLValueString($_POST['msg_2002'], "int"),
                       GetSQLValueString($_POST['msg_2003'], "int"),
                       GetSQLValueString($_POST['msg_2004'], "int"),
                       GetSQLValueString($_POST['msg_2005'], "int"),
                       GetSQLValueString($_POST['owner'], "text"),
                       GetSQLValueString($_POST['pharmacy_number'], "int"));

  mysql_select_db($database_symagoRx, $symagoRx);
  $Result1 = mysql_query($updateSQL, $symagoRx) or die(mysql_error());

  $updateGoTo = "confirmation.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$colname_rsPharmacyName = "-1";
if (isset($_GET['pharmacyNumber'])) {
  $colname_rsPharmacyName = $_GET['pharmacyNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacyName = sprintf("SELECT pharmacy_name FROM symagorx_dnis WHERE pharmacy_number = %s", GetSQLValueString($colname_rsPharmacyName, "int"));
$rsPharmacyName = mysql_query($query_rsPharmacyName, $symagoRx) or die(mysql_error());
$row_rsPharmacyName = mysql_fetch_assoc($rsPharmacyName);
$totalRows_rsPharmacyName = mysql_num_rows($rsPharmacyName);

$colname_rsMessages = "-1";
if (isset($_GET['pharmacyNumber'])) {
  $colname_rsMessages = $_GET['pharmacyNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsMessages = sprintf("SELECT * FROM symagorx_special_messages WHERE pharmacy_number = %s", GetSQLValueString($colname_rsMessages, "int"));
$rsMessages = mysql_query($query_rsMessages, $symagoRx) or die(mysql_error());
$row_rsMessages = mysql_fetch_assoc($rsMessages);
$totalRows_rsMessages = mysql_num_rows($rsMessages);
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
<link href="SpryAssets/SpryTooltip.css" rel="stylesheet" type="text/css" />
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
			<h1 class="title"> <?php echo $row_rsPharmacyName['pharmacy_name']; ?> special messages</h1>
			<div class="entry">
			  <p>You can toggle each special message on and off here. The special messages are recorded via the special message recording feature via the IVR. Each message is played in order at the begining of a call.</p>
			</div>
			<div class="meta">
              <form action="<?php echo $editFormAction; ?>" method="post" id="form1">
                <table width="60%" align="center">
                  <tr valign="baseline">
                    <th align="right">Message 2001:</th>
                    <td><select name="msg_2001">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsMessages['msg_2001'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>On</option>
                      <option value="0" <?php if (!(strcmp(0, htmlentities($row_rsMessages['msg_2001'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Off</option>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Message 2002:</th>
                    <td><select name="msg_2002">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsMessages['msg_2002'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>On</option>
                      <option value="0" <?php if (!(strcmp(0, htmlentities($row_rsMessages['msg_2002'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Off</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Message 2003:</th>
                    <td><select name="msg_2003">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsMessages['msg_2003'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>On</option>
                      <option value="0" <?php if (!(strcmp(0, htmlentities($row_rsMessages['msg_2003'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Off</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Message 2004:</th>
                    <td><select name="msg_2004">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsMessages['msg_2004'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>On</option>
                      <option value="0" <?php if (!(strcmp(0, htmlentities($row_rsMessages['msg_2004'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Off</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Message 2005:</th>
                    <td><select name="msg_2005">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsMessages['msg_2005'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>On</option>
                      <option value="0" <?php if (!(strcmp(0, htmlentities($row_rsMessages['msg_2005'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Off</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" /></td>
                  </tr>
                </table>
                <input type="hidden" name="owner" value="<?php echo $_SESSION['MM_Username']; ?>" />
                <input type="hidden" name="MM_update" value="form1" />
                <input type="hidden" name="pharmacy_number" value="<?php echo $row_rsMessages['pharmacy_number']; ?>" />
                <br /><center><input type="submit" value="Update Messages" /></center>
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
<div class="tooltipContent" id="sprytooltip5">toggles on/off special message 2005.</div>
<div class="tooltipContent" id="sprytooltip4">toggles on/off special message 2004.</div>
<div class="tooltipContent" id="sprytooltip3">toggles on/off special message 2003.</div>
<div class="tooltipContent" id="sprytooltip2">toggles on/off special message 2002.</div>
<div class="tooltipContent" id="sprytooltip1">toggles on/off special message 2001.</div>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<script type="text/javascript">
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger1");
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger2");
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger3");
var sprytooltip4 = new Spry.Widget.Tooltip("sprytooltip4", "#sprytrigger4");
var sprytooltip5 = new Spry.Widget.Tooltip("sprytooltip5", "#sprytrigger5");
</script>
</body>
</html>
<?php
mysql_free_result($rsPharmacyName);

mysql_free_result($rsMessages);
?>
