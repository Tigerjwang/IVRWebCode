<?php require_once('Connections/symagoRx.php'); ?>
<?php require_once('logAttempt.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "2";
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
  $updateSQL = sprintf("UPDATE symagorx_system_settings SET owner=%s, scriptlog=%s, Rx_number_len_min=%s, Rx_number_len_max=%s, Admin_password=%s, menu_msg_repeat=%s, maxwait=%s, interdigit=%s, URL_Mode=%s, test_URL=%s, integration_URL=%s, live_URL=%s WHERE pharmacy_number=%s",
                       GetSQLValueString($_POST['owner'], "text"),
                       GetSQLValueString($_POST['debugLogging'], "int"),
                       GetSQLValueString($_POST['Rx_number_len_min'], "int"),
                       GetSQLValueString($_POST['Rx_number_len_max'], "int"),
                       GetSQLValueString($_POST['Admin_password'], "text"),
                       GetSQLValueString($_POST['menu_msg_repeat'], "int"),
                       GetSQLValueString($_POST['maxwait'], "int"),
                       GetSQLValueString($_POST['interdigit'], "int"),
                       GetSQLValueString($_POST['URL_Mode'], "text"),
                       GetSQLValueString($_POST['test_URL'], "text"),
                       GetSQLValueString($_POST['integration_URL'], "text"),
                       GetSQLValueString($_POST['live_URL'], "text"),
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

$colname_rsSettings = "-1";
if (isset($_GET['pharmacyNumber'])) {
  $colname_rsSettings = $_GET['pharmacyNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsSettings = sprintf("SELECT * FROM symagorx_system_settings WHERE pharmacy_number = %s", GetSQLValueString($colname_rsSettings, "int"));
$rsSettings = mysql_query($query_rsSettings, $symagoRx) or die(mysql_error());
$row_rsSettings = mysql_fetch_assoc($rsSettings);
$totalRows_rsSettings = mysql_num_rows($rsSettings);

$colname_rsPharmacy = "-1";
if (isset($_GET['pharmacyNumber'])) {
  $colname_rsPharmacy = $_GET['pharmacyNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacy = sprintf("SELECT pharmacy_name FROM symagorx_dnis WHERE pharmacy_number = %s", GetSQLValueString($colname_rsPharmacy, "int"));
$rsPharmacy = mysql_query($query_rsPharmacy, $symagoRx) or die(mysql_error());
$row_rsPharmacy = mysql_fetch_assoc($rsPharmacy);
$totalRows_rsPharmacy = mysql_num_rows($rsPharmacy);
 
$pharmacyNumber = $_GET['pharmacyNumber']; 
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
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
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
			<h1 class="title"><?php echo $row_rsPharmacy['pharmacy_name']; ?> system settings</h1>
			<div class="entry">
			  <p>The settings for each Pharmacy can be changed here. These settings directly change the IVR application in real-time. Please be careful when making any changes here.</p>
			</div>
			<div class="meta">
              
              <p>&nbsp;</p>
              <form action="<?php echo $editFormAction; ?>" method="post" id="form1">
                <table width="100%" align="center">
                  <tr valign="baseline">
                    <th width="35%" align="right">Rx Number min length:</th>
                    <td><select name="Rx_number_len_min">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>1</option>
                      <option value="2" <?php if (!(strcmp(2, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>2</option>
                      <option value="3" <?php if (!(strcmp(3, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>3</option>
                      <option value="4" <?php if (!(strcmp(4, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>4</option>
                      <option value="5" <?php if (!(strcmp(5, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>5</option>
                      <option value="6" <?php if (!(strcmp(6, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>6</option>
                      <option value="7" <?php if (!(strcmp(7, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>7</option>
                      <option value="8" <?php if (!(strcmp(8, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>8</option>
                      <option value="9" <?php if (!(strcmp(9, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>9</option>
                      <option value="10" <?php if (!(strcmp(10, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>10</option>
                      <option value="11" <?php if (!(strcmp(11, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>11</option>
                      <option value="12" <?php if (!(strcmp(12, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>12</option>
                      <option value="13" <?php if (!(strcmp(13, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>13</option>
                      <option value="14" <?php if (!(strcmp(14, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>14</option>
                      <option value="15" <?php if (!(strcmp(15, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>15</option>
                      <option value="16" <?php if (!(strcmp(16, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>16</option>
                      <option value="17" <?php if (!(strcmp(17, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>17</option>
                      <option value="18" <?php if (!(strcmp(18, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>18</option>
                      <option value="19" <?php if (!(strcmp(19, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>19</option>
                      <option value="20" <?php if (!(strcmp(20, htmlentities($row_rsSettings['Rx_number_len_min'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>20</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th width="35%" align="right">Rx Number max length:</th>
                    <td><select name="Rx_number_len_max">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>1</option>
                      <option value="2" <?php if (!(strcmp(2, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>2</option>
                      <option value="3" <?php if (!(strcmp(3, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>3</option>
                      <option value="4" <?php if (!(strcmp(4, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>4</option>
                      <option value="5" <?php if (!(strcmp(5, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>5</option>
                      <option value="6" <?php if (!(strcmp(6, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>6</option>
                      <option value="7" <?php if (!(strcmp(7, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>7</option>
                      <option value="8" <?php if (!(strcmp(8, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>8</option>
                      <option value="9" <?php if (!(strcmp(9, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>9</option>
                      <option value="10" <?php if (!(strcmp(10, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>10</option>
                      <option value="11" <?php if (!(strcmp(11, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>11</option>
                      <option value="12" <?php if (!(strcmp(12, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>12</option>
                      <option value="13" <?php if (!(strcmp(13, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>13</option>
                      <option value="14" <?php if (!(strcmp(14, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>14</option>
                      <option value="15" <?php if (!(strcmp(15, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>15</option>
                      <option value="16" <?php if (!(strcmp(16, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>16</option>
                      <option value="17" <?php if (!(strcmp(17, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>17</option>
                      <option value="18" <?php if (!(strcmp(18, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>18</option>
                      <option value="19" <?php if (!(strcmp(19, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>19</option>
                      <option value="20" <?php if (!(strcmp(20, htmlentities($row_rsSettings['Rx_number_len_max'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>20</option>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th width="35%" align="right">IVR Admin Password:</th>
                    <td><span id="sprytextfield4">
                    <input type="text" name="Admin_password" value="<?php echo htmlentities($row_rsSettings['Admin_password'], ENT_COMPAT, 'utf-8'); ?>" size="4" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMinCharsMsg">4 digits Please.</span><span class="textfieldMaxCharsMsg">4 digits Please.</span><span class="textfieldInvalidFormatMsg">Invalid Format.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Debug Logging:</th>
                    <td><label for="debugLogging"></label>
                      <select name="debugLogging" id="debugLogging">
                        <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsSettings['scriptlog'], ENT_COMPAT, 'utf-8')))) {echo "selected=\"selected\"";} ?>>Maximum</option>
                        <option value="0" <?php if (!(strcmp(0, htmlentities($row_rsSettings['scriptlog'], ENT_COMPAT, 'utf-8')))) {echo "selected=\"selected\"";} ?>>Minimum</option>
</select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger11" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th width="35%" align="right">Repeat Menu Message:</th>
                    <td><select name="menu_msg_repeat">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsSettings['menu_msg_repeat'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>1</option>
                      <option value="2" <?php if (!(strcmp(2, htmlentities($row_rsSettings['menu_msg_repeat'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>2</option>
                      <option value="3" <?php if (!(strcmp(3, htmlentities($row_rsSettings['menu_msg_repeat'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>3</option>
                      <option value="4" <?php if (!(strcmp(4, htmlentities($row_rsSettings['menu_msg_repeat'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>4</option>
                      <option value="5" <?php if (!(strcmp(5, htmlentities($row_rsSettings['menu_msg_repeat'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>5</option>
                      <option value="6" <?php if (!(strcmp(6, htmlentities($row_rsSettings['menu_msg_repeat'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>6</option>
                      <option value="7" <?php if (!(strcmp(7, htmlentities($row_rsSettings['menu_msg_repeat'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>7</option>
                      <option value="8" <?php if (!(strcmp(8, htmlentities($row_rsSettings['menu_msg_repeat'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>8</option>
                      <option value="9" <?php if (!(strcmp(9, htmlentities($row_rsSettings['menu_msg_repeat'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>9</option>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th width="35%" align="right">Menu Max-wait timeout (secs):</th>
                    <td><select name="maxwait">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsSettings['maxwait'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>1</option>
                      <option value="2" <?php if (!(strcmp(2, htmlentities($row_rsSettings['maxwait'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>2</option>
                      <option value="3" <?php if (!(strcmp(3, htmlentities($row_rsSettings['maxwait'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>3</option>
                      <option value="4" <?php if (!(strcmp(4, htmlentities($row_rsSettings['maxwait'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>4</option>
                      <option value="5" <?php if (!(strcmp(5, htmlentities($row_rsSettings['maxwait'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>5</option>
                      <option value="6" <?php if (!(strcmp(6, htmlentities($row_rsSettings['maxwait'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>6</option>
                      <option value="7" <?php if (!(strcmp(7, htmlentities($row_rsSettings['maxwait'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>7</option>
                      <option value="8" <?php if (!(strcmp(8, htmlentities($row_rsSettings['maxwait'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>8</option>
                      <option value="9" <?php if (!(strcmp(9, htmlentities($row_rsSettings['maxwait'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>9</option>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th width="35%" align="right">Menu Inter-digit timeout (secs):</th>
                    <td><select name="interdigit">
                      <option value="1" <?php if (!(strcmp(1, htmlentities($row_rsSettings['interdigit'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>1</option>
                      <option value="2" <?php if (!(strcmp(2, htmlentities($row_rsSettings['interdigit'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>2</option>
                      <option value="3" <?php if (!(strcmp(3, htmlentities($row_rsSettings['interdigit'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>3</option>
                      <option value="4" <?php if (!(strcmp(4, htmlentities($row_rsSettings['interdigit'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>4</option>
                      <option value="5" <?php if (!(strcmp(5, htmlentities($row_rsSettings['interdigit'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>5</option>
                      <option value="6" <?php if (!(strcmp(6, htmlentities($row_rsSettings['interdigit'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>6</option>
                      <option value="7" <?php if (!(strcmp(7, htmlentities($row_rsSettings['interdigit'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>7</option>
                      <option value="8" <?php if (!(strcmp(8, htmlentities($row_rsSettings['interdigit'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>8</option>
                      <option value="9" <?php if (!(strcmp(9, htmlentities($row_rsSettings['interdigit'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>9</option>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger6" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th width="35%" align="right">EPIC Mode:</th>
                    <td><select name="URL_Mode">
                      <option value="TEST" <?php if (!(strcmp("TEST", htmlentities($row_rsSettings['URL_Mode'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>TEST</option>
                      <option value="INTEGRATION" <?php if (!(strcmp("INTEGRATION", htmlentities($row_rsSettings['URL_Mode'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>INTEGRATION</option>
                      <option value="LIVE" <?php if (!(strcmp("LIVE", htmlentities($row_rsSettings['URL_Mode'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>LIVE</option>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger7" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th width="35%" align="right">Test URL:</th>
                    <td><span id="sprytextfield1">
                      <input type="text" name="test_URL" value="<?php echo htmlentities($row_rsSettings['test_URL'], ENT_COMPAT, 'utf-8'); ?>" size="75" />
                    <span class="textfieldRequiredMsg">Required.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger8" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th width="35%" align="right">Integration URL:</th>
                    <td><span id="sprytextfield2">
                      <input type="text" name="integration_URL" value="<?php echo htmlentities($row_rsSettings['integration_URL'], ENT_COMPAT, 'utf-8'); ?>" size="75" />
                    <span class="textfieldRequiredMsg">Required.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger9" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th width="35%" align="right">Live URL:</th>
                    <td><span id="sprytextfield3">
                      <input type="text" name="live_URL" value="<?php echo htmlentities($row_rsSettings['live_URL'], ENT_COMPAT, 'utf-8'); ?>" size="75" />
                    <span class="textfieldRequiredMsg">Required.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger10" /></td>
                  </tr>
                </table>
                <input type="hidden" name="MM_update" value="form1" />
                <input type="hidden" name="pharmacy_number" value="<?php echo $row_rsSettings['pharmacy_number']; ?>" />
                <input type="hidden" name="owner" id="owner" value="<?php echo $_SESSION['MM_Username'] ?>" />
                <br /><center><input type="submit" value="Update Settings" /></center>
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
<div class="tooltipContent" id="sprytooltip11">If this is set to 'Maximum', all data will be written<br />to the datastat file including data returned from Epic.<br />This feature should only be set to 'Maximum' during integration <br />testing or trying to debug a problem after going <br />live.  Once the system is live or after the problem is fixed this<br />feature should be set back to 'Minimum'.  If this feature is<br />set to 'Minimum', only ADP data will be written to the log.</div>
<div class="tooltipContent" id="sprytooltip10">Stores the live URL for the pharmacy.</div>
<div class="tooltipContent" id="sprytooltip9">Stores the integration URL for the pharmacy.</div>
<div class="tooltipContent" id="sprytooltip8">Stores the test URL for the pharmacy.</div>
<div class="tooltipContent" id="sprytooltip7">Indicates which URL the pharmacy should <br />
be pointed to.  Typically the test<br />URL points to the Corp Epic test URL<br />The Integration points to the Test <br />client URL.  The Live points to the <br />Live Client URL.</div>
<div class="tooltipContent" id="sprytooltip1">Maximum time in seconds to wait <br />
between digits a caller has entered.</div>
<div class="tooltipContent" id="sprytooltip6">Maximum time in seconds to wait <br />after a message has been played before<br />a caller enters a value.</div>
<div class="tooltipContent" id="sprytooltip5">Number of times to repeat the menu <br />
message before transfering the caller.</div>
<div class="tooltipContent" id="sprytooltip4">This is the password required in <br />
order to record special messages for the pharmacy.</div>
<div class="tooltipContent" id="sprytooltip3">Enter the largest valid Rx number length here.</div>
<div class="tooltipContent" id="sprytooltip2">Enter the smallest valid Rx number length here.</div>

<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1");
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2");
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3");
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4", "integer", {minChars:4, maxChars:4});
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger1");
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger2");
var sprytooltip4 = new Spry.Widget.Tooltip("sprytooltip4", "#sprytrigger3");
var sprytooltip5 = new Spry.Widget.Tooltip("sprytooltip5", "#sprytrigger4");
var sprytooltip6 = new Spry.Widget.Tooltip("sprytooltip6", "#sprytrigger5");
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger6");
var sprytooltip7 = new Spry.Widget.Tooltip("sprytooltip7", "#sprytrigger7");
var sprytooltip8 = new Spry.Widget.Tooltip("sprytooltip8", "#sprytrigger8");
var sprytooltip9 = new Spry.Widget.Tooltip("sprytooltip9", "#sprytrigger9");
var sprytooltip10 = new Spry.Widget.Tooltip("sprytooltip10", "#sprytrigger10");
var sprytooltip11 = new Spry.Widget.Tooltip("sprytooltip11", "#sprytrigger11");
</script>
</body>
</html>
<?php
mysql_free_result($rsSettings);

mysql_free_result($rsPharmacy);
?>
