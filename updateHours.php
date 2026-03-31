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
  $updateSQL = sprintf("UPDATE symagorx_hours SET owner=%s, sundayStart=%s, sundayStop=%s, sundayLunchStart=%s, sundayLunchStop=%s, mondayStart=%s, mondayStop=%s, mondayLunchStart=%s, mondayLunchStop=%s, tuesdayStart=%s, tuesdayStop=%s, tuesdayLunchStart=%s, tuesdayLunchStop=%s, wednesdayStart=%s, wednesdayStop=%s, wednesdayLunchStart=%s, wednesdayLunchStop=%s, thursdayStart=%s, thursdayStop=%s, thursdayLunchStart=%s, thursdayLunchStop=%s, fridayStart=%s, fridayStop=%s, fridayLunchStart=%s, fridayLunchStop=%s, saturdayStart=%s, saturdayStop=%s, saturdayLunchStart=%s, saturdayLunchStop=%s WHERE hours_number=%s",
                       GetSQLValueString($_POST['owner'], "text"),
                       GetSQLValueString($_POST['sundayStart'], "text"),
                       GetSQLValueString($_POST['sundayStop'], "text"),
                       GetSQLValueString($_POST['sundayLunchStart'], "text"),
                       GetSQLValueString($_POST['sundayLunchStop'], "text"),
                       GetSQLValueString($_POST['mondayStart'], "text"),
                       GetSQLValueString($_POST['mondayStop'], "text"),
                       GetSQLValueString($_POST['mondayLunchStart'], "text"),
                       GetSQLValueString($_POST['mondayLunchStop'], "text"),
                       GetSQLValueString($_POST['tuesdayStart'], "text"),
                       GetSQLValueString($_POST['tuesdayStop'], "text"),
                       GetSQLValueString($_POST['tuesdayLunchStart'], "text"),
                       GetSQLValueString($_POST['tuesdayLunchStop'], "text"),
                       GetSQLValueString($_POST['wednesdayStart'], "text"),
                       GetSQLValueString($_POST['wednesdayStop'], "text"),
                       GetSQLValueString($_POST['wednesdayLunchStart'], "text"),
                       GetSQLValueString($_POST['wednesdayLunchStop'], "text"),
                       GetSQLValueString($_POST['thursdayStart'], "text"),
                       GetSQLValueString($_POST['thursdayStop'], "text"),
                       GetSQLValueString($_POST['thursdayLunchStart'], "text"),
                       GetSQLValueString($_POST['thursdayLunchStop'], "text"),
                       GetSQLValueString($_POST['fridayStart'], "text"),
                       GetSQLValueString($_POST['fridayStop'], "text"),
                       GetSQLValueString($_POST['fridayLunchStart'], "text"),
                       GetSQLValueString($_POST['fridayLunchStop'], "text"),
                       GetSQLValueString($_POST['saturdayStart'], "text"),
                       GetSQLValueString($_POST['saturdayStop'], "text"),
                       GetSQLValueString($_POST['saturdayLunchStart'], "text"),
                       GetSQLValueString($_POST['saturdayLunchStop'], "text"),
                       GetSQLValueString($_POST['hours_number'], "int"));

  mysql_select_db($database_symagoRx, $symagoRx);
  $Result1 = mysql_query($updateSQL, $symagoRx) or die(mysql_error());

  $updateGoTo = "confirmation.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$colname_rsHours = "-1";
if (isset($_GET['pharmacyNumber'])) {
  $colname_rsHours = $_GET['pharmacyNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHours = sprintf("SELECT * FROM symagorx_hours WHERE pharmacy_number = %s", GetSQLValueString($colname_rsHours, "int"));
$rsHours = mysql_query($query_rsHours, $symagoRx) or die(mysql_error());
$row_rsHours = mysql_fetch_assoc($rsHours);
$totalRows_rsHours = mysql_num_rows($rsHours);

$colname_rsPharmacyName = "-1";
if (isset($_GET['pharmacyNumber'])) {
  $colname_rsPharmacyName = $_GET['pharmacyNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacyName = sprintf("SELECT * FROM symagorx_dnis WHERE pharmacy_number = %s", GetSQLValueString($colname_rsPharmacyName, "int"));
$rsPharmacyName = mysql_query($query_rsPharmacyName, $symagoRx) or die(mysql_error());
$row_rsPharmacyName = mysql_fetch_assoc($rsPharmacyName);
$totalRows_rsPharmacyName = mysql_num_rows($rsPharmacyName);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu = mysql_query($query_rsHoursMenu, $symagoRx) or die(mysql_error());
$row_rsHoursMenu = mysql_fetch_assoc($rsHoursMenu);
$totalRows_rsHoursMenu = mysql_num_rows($rsHoursMenu);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu2 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu2 = mysql_query($query_rsHoursMenu2, $symagoRx) or die(mysql_error());
$row_rsHoursMenu2 = mysql_fetch_assoc($rsHoursMenu2);
$totalRows_rsHoursMenu2 = mysql_num_rows($rsHoursMenu2);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu3 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu3 = mysql_query($query_rsHoursMenu3, $symagoRx) or die(mysql_error());
$row_rsHoursMenu3 = mysql_fetch_assoc($rsHoursMenu3);
$totalRows_rsHoursMenu3 = mysql_num_rows($rsHoursMenu3);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu4 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu4 = mysql_query($query_rsHoursMenu4, $symagoRx) or die(mysql_error());
$row_rsHoursMenu4 = mysql_fetch_assoc($rsHoursMenu4);
$totalRows_rsHoursMenu4 = mysql_num_rows($rsHoursMenu4);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu5 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu5 = mysql_query($query_rsHoursMenu5, $symagoRx) or die(mysql_error());
$row_rsHoursMenu5 = mysql_fetch_assoc($rsHoursMenu5);
$totalRows_rsHoursMenu5 = mysql_num_rows($rsHoursMenu5);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu6 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu6 = mysql_query($query_rsHoursMenu6, $symagoRx) or die(mysql_error());
$row_rsHoursMenu6 = mysql_fetch_assoc($rsHoursMenu6);
$totalRows_rsHoursMenu6 = mysql_num_rows($rsHoursMenu6);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu7 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu7 = mysql_query($query_rsHoursMenu7, $symagoRx) or die(mysql_error());
$row_rsHoursMenu7 = mysql_fetch_assoc($rsHoursMenu7);
$totalRows_rsHoursMenu7 = mysql_num_rows($rsHoursMenu7);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu8 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu8 = mysql_query($query_rsHoursMenu8, $symagoRx) or die(mysql_error());
$row_rsHoursMenu8 = mysql_fetch_assoc($rsHoursMenu8);
$totalRows_rsHoursMenu8 = mysql_num_rows($rsHoursMenu8);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu9 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu9 = mysql_query($query_rsHoursMenu9, $symagoRx) or die(mysql_error());
$row_rsHoursMenu9 = mysql_fetch_assoc($rsHoursMenu9);
$totalRows_rsHoursMenu9 = mysql_num_rows($rsHoursMenu9);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu10 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu10 = mysql_query($query_rsHoursMenu10, $symagoRx) or die(mysql_error());
$row_rsHoursMenu10 = mysql_fetch_assoc($rsHoursMenu10);
$totalRows_rsHoursMenu10 = mysql_num_rows($rsHoursMenu10);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu11 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu11 = mysql_query($query_rsHoursMenu11, $symagoRx) or die(mysql_error());
$row_rsHoursMenu11 = mysql_fetch_assoc($rsHoursMenu11);
$totalRows_rsHoursMenu11 = mysql_num_rows($rsHoursMenu11);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu12 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu12 = mysql_query($query_rsHoursMenu12, $symagoRx) or die(mysql_error());
$row_rsHoursMenu12 = mysql_fetch_assoc($rsHoursMenu12);
$totalRows_rsHoursMenu12 = mysql_num_rows($rsHoursMenu12);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu13 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu13 = mysql_query($query_rsHoursMenu13, $symagoRx) or die(mysql_error());
$row_rsHoursMenu13 = mysql_fetch_assoc($rsHoursMenu13);
$totalRows_rsHoursMenu13 = mysql_num_rows($rsHoursMenu13);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu14 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu14 = mysql_query($query_rsHoursMenu14, $symagoRx) or die(mysql_error());
$row_rsHoursMenu14 = mysql_fetch_assoc($rsHoursMenu14);
$totalRows_rsHoursMenu14 = mysql_num_rows($rsHoursMenu14);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu15 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu15 = mysql_query($query_rsHoursMenu15, $symagoRx) or die(mysql_error());
$row_rsHoursMenu15 = mysql_fetch_assoc($rsHoursMenu15);
$totalRows_rsHoursMenu15 = mysql_num_rows($rsHoursMenu15);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu16 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu16 = mysql_query($query_rsHoursMenu16, $symagoRx) or die(mysql_error());
$row_rsHoursMenu16 = mysql_fetch_assoc($rsHoursMenu16);
$totalRows_rsHoursMenu16 = mysql_num_rows($rsHoursMenu16);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu17 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu17 = mysql_query($query_rsHoursMenu17, $symagoRx) or die(mysql_error());
$row_rsHoursMenu17 = mysql_fetch_assoc($rsHoursMenu17);
$totalRows_rsHoursMenu17 = mysql_num_rows($rsHoursMenu17);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu18 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu18 = mysql_query($query_rsHoursMenu18, $symagoRx) or die(mysql_error());
$row_rsHoursMenu18 = mysql_fetch_assoc($rsHoursMenu18);
$totalRows_rsHoursMenu18 = mysql_num_rows($rsHoursMenu18);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu19 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu19 = mysql_query($query_rsHoursMenu19, $symagoRx) or die(mysql_error());
$row_rsHoursMenu19 = mysql_fetch_assoc($rsHoursMenu19);
$totalRows_rsHoursMenu19 = mysql_num_rows($rsHoursMenu19);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu20 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu20 = mysql_query($query_rsHoursMenu20, $symagoRx) or die(mysql_error());
$row_rsHoursMenu20 = mysql_fetch_assoc($rsHoursMenu20);
$totalRows_rsHoursMenu20 = mysql_num_rows($rsHoursMenu20);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu21 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu21 = mysql_query($query_rsHoursMenu21, $symagoRx) or die(mysql_error());
$row_rsHoursMenu21 = mysql_fetch_assoc($rsHoursMenu21);
$totalRows_rsHoursMenu21 = mysql_num_rows($rsHoursMenu21);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu22 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu22 = mysql_query($query_rsHoursMenu22, $symagoRx) or die(mysql_error());
$row_rsHoursMenu22 = mysql_fetch_assoc($rsHoursMenu22);
$totalRows_rsHoursMenu22 = mysql_num_rows($rsHoursMenu22);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu23 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu23 = mysql_query($query_rsHoursMenu23, $symagoRx) or die(mysql_error());
$row_rsHoursMenu23 = mysql_fetch_assoc($rsHoursMenu23);
$totalRows_rsHoursMenu23 = mysql_num_rows($rsHoursMenu23);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu24 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu24 = mysql_query($query_rsHoursMenu24, $symagoRx) or die(mysql_error());
$row_rsHoursMenu24 = mysql_fetch_assoc($rsHoursMenu24);
$totalRows_rsHoursMenu24 = mysql_num_rows($rsHoursMenu24);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu25 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu25 = mysql_query($query_rsHoursMenu25, $symagoRx) or die(mysql_error());
$row_rsHoursMenu25 = mysql_fetch_assoc($rsHoursMenu25);
$totalRows_rsHoursMenu25 = mysql_num_rows($rsHoursMenu25);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu26 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu26 = mysql_query($query_rsHoursMenu26, $symagoRx) or die(mysql_error());
$row_rsHoursMenu26 = mysql_fetch_assoc($rsHoursMenu26);
$totalRows_rsHoursMenu26 = mysql_num_rows($rsHoursMenu26);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu27 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu27 = mysql_query($query_rsHoursMenu27, $symagoRx) or die(mysql_error());
$row_rsHoursMenu27 = mysql_fetch_assoc($rsHoursMenu27);
$totalRows_rsHoursMenu27 = mysql_num_rows($rsHoursMenu27);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu28 = "SELECT * FROM symagorx_hours_menu";
$rsHoursMenu28 = mysql_query($query_rsHoursMenu28, $symagoRx) or die(mysql_error());
$row_rsHoursMenu28 = mysql_fetch_assoc($rsHoursMenu28);
$totalRows_rsHoursMenu28 = mysql_num_rows($rsHoursMenu28);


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
			<h1 class="title"><?php echo $row_rsPharmacyName['pharmacy_name']; ?> hours of operation</h1>
			<div class="entry">
			  <p>You can modify the hours of operation below.</p>
			</div>
			<div class="meta">
              <form action="<?php echo $editFormAction; ?>" method="post" id="form1">
                <table width="60%" align="center">
                  <tr valign="baseline">
                    <th width="60%" align="right">Sunday Open:</th>
                    <td align="left"><select name="sundayStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu['hour_value'], htmlentities($row_rsHours['sundayStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu = mysql_fetch_assoc($rsHoursMenu));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Sunday Close:</th>
                    <td align="left"><select name="sundayStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu2['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu2['hour_value'], htmlentities($row_rsHours['sundayStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu2['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu2 = mysql_fetch_assoc($rsHoursMenu2));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Sunday Lunch Break Start:</th>
                    <td align="left"><select name="sundayLunchStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu3['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu3['hour_value'], htmlentities($row_rsHours['sundayLunchStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu3['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu3 = mysql_fetch_assoc($rsHoursMenu3));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Sunday Lunch Break Stop:</th>
                    <td align="left"><select name="sundayLunchStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu4['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu4['hour_value'], htmlentities($row_rsHours['sundayLunchStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu4['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu4 = mysql_fetch_assoc($rsHoursMenu4));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">&nbsp;</th>
                    <td align="left">&nbsp;</td>
                  </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Monday Open:</th>
                    <td align="left"><select name="mondayStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu5['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu5['hour_value'], htmlentities($row_rsHours['mondayStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu5['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu5 = mysql_fetch_assoc($rsHoursMenu5));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Monday Close:</th>
                    <td align="left"><select name="mondayStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu6['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu6['hour_value'], htmlentities($row_rsHours['mondayStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu6['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu6 = mysql_fetch_assoc($rsHoursMenu6));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger6" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Monday Lunch Break Start:</th>
                    <td align="left"><select name="mondayLunchStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu7['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu7['hour_value'], htmlentities($row_rsHours['mondayLunchStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu7['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu7 = mysql_fetch_assoc($rsHoursMenu7));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger7" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Monday Lunch Break Stop:</th>
                    <td align="left"><select name="mondayLunchStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu8['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu8['hour_value'], htmlentities($row_rsHours['mondayLunchStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu8['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu8 = mysql_fetch_assoc($rsHoursMenu8));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger8" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">&nbsp;</th>
                    <td align="left">&nbsp;</td>
                  </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Tuesday Open:</th>
                    <td align="left"><select name="tuesdayStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu9['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu9['hour_value'], htmlentities($row_rsHours['tuesdayStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu9['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu9 = mysql_fetch_assoc($rsHoursMenu9));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger9" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Tuesday Close:</th>
                    <td align="left"><select name="tuesdayStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu10['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu10['hour_value'], htmlentities($row_rsHours['tuesdayStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu10['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu10 = mysql_fetch_assoc($rsHoursMenu10));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger10" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Tuesday Lunch Break Start:</th>
                    <td align="left"><select name="tuesdayLunchStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu11['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu11['hour_value'], htmlentities($row_rsHours['tuesdayLunchStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu11['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu11 = mysql_fetch_assoc($rsHoursMenu11));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger11" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Tuesday Lunch Break Stop:</th>
                    <td align="left"><select name="tuesdayLunchStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu12['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu12['hour_value'], htmlentities($row_rsHours['tuesdayLunchStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu12['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu12 = mysql_fetch_assoc($rsHoursMenu12));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger12" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">&nbsp;</th>
                    <td align="left">&nbsp;</td>
                  </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Wednesday Open:</th>
                    <td align="left"><select name="wednesdayStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu13['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu13['hour_value'], htmlentities($row_rsHours['wednesdayStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu13['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu13 = mysql_fetch_assoc($rsHoursMenu13));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger13" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Wednesday Close:</th>
                    <td align="left"><select name="wednesdayStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu14['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu14['hour_value'], htmlentities($row_rsHours['wednesdayStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu14['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu14 = mysql_fetch_assoc($rsHoursMenu14));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger14" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Wednesday Lunch Break Start:</th>
                    <td align="left"><select name="wednesdayLunchStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu15['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu15['hour_value'], htmlentities($row_rsHours['wednesdayLunchStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu15['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu15 = mysql_fetch_assoc($rsHoursMenu15));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger15" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Wednesday Lunch Break Stop:</th>
                    <td align="left"><select name="wednesdayLunchStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu16['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu16['hour_value'], htmlentities($row_rsHours['wednesdayLunchStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu16['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu16 = mysql_fetch_assoc($rsHoursMenu16));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger16" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">&nbsp;</th>
                    <td align="left">&nbsp;</td>
                  </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Thursday Open:</th>
                    <td align="left"><select name="thursdayStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu17['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu17['hour_value'], htmlentities($row_rsHours['thursdayStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu17['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu17 = mysql_fetch_assoc($rsHoursMenu17));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger17" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Thursday Open:</th>
                    <td align="left"><select name="thursdayStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu18['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu18['hour_value'], htmlentities($row_rsHours['thursdayStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu18['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu18 = mysql_fetch_assoc($rsHoursMenu18));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger18" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Thursday Lunch Break Start:</th>
                    <td align="left"><select name="thursdayLunchStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu19['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu19['hour_value'], htmlentities($row_rsHours['thursdayLunchStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu19['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu19 = mysql_fetch_assoc($rsHoursMenu19));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger19" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Thursday Lunch Break Stop:</th>
                    <td align="left"><select name="thursdayLunchStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu20['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu20['hour_value'], htmlentities($row_rsHours['thursdayLunchStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu20['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu20 = mysql_fetch_assoc($rsHoursMenu20));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger20" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">&nbsp;</th>
                    <td align="left">&nbsp;</td>
                  </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Friday Open:</th>
                    <td align="left"><select name="fridayStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu21['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu21['hour_value'], htmlentities($row_rsHours['fridayStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu21['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu21 = mysql_fetch_assoc($rsHoursMenu21));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger21" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Friday Close:</th>
                    <td align="left"><select name="fridayStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu22['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu22['hour_value'], htmlentities($row_rsHours['fridayStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu22['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu22 = mysql_fetch_assoc($rsHoursMenu22));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger22" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Friday Lunch Break Start:</th>
                    <td align="left"><select name="fridayLunchStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu23['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu23['hour_value'], htmlentities($row_rsHours['fridayLunchStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu23['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu23 = mysql_fetch_assoc($rsHoursMenu23));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger23" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Friday Lunch Break Stop:</th>
                    <td align="left"><select name="fridayLunchStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu24['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu24['hour_value'], htmlentities($row_rsHours['fridayLunchStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu24['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu24 = mysql_fetch_assoc($rsHoursMenu24));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger24" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">&nbsp;</th>
                    <td align="left">&nbsp;</td>
                  </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Saturday Open:</th>
                    <td align="left"><select name="saturdayStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu25['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu25['hour_value'], htmlentities($row_rsHours['saturdayStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu25['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu25 = mysql_fetch_assoc($rsHoursMenu25));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger25" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Saturday Close:</th>
                    <td align="left"><select name="saturdayStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu26['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu26['hour_value'], htmlentities($row_rsHours['saturdayStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu26['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu26 = mysql_fetch_assoc($rsHoursMenu26));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger26" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Saturday Lunch Break Start:</th>
                    <td align="left"><select name="saturdayLunchStart">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu27['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu27['hour_value'], htmlentities($row_rsHours['saturdayLunchStart'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu27['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu27 = mysql_fetch_assoc($rsHoursMenu27));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger27" /></td>
                  </tr>
                  <tr> </tr>
                  <tr valign="baseline">
                    <th width="60%" align="right">Saturday Lunch Break Stop:</th>
                    <td align="left"><select name="saturdayLunchStop">
                      <?php 
do {  
?>
                      <option value="<?php echo $row_rsHoursMenu28['hour_value']?>" <?php if (!(strcmp($row_rsHoursMenu28['hour_value'], htmlentities($row_rsHours['saturdayLunchStop'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_rsHoursMenu28['hour_label']?></option>
                      <?php
} while ($row_rsHoursMenu28 = mysql_fetch_assoc($rsHoursMenu28));
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger28" /></td>
                  </tr>
                  <tr> </tr>
                </table>
                <input type="hidden" name="hours_number" value="<?php echo $row_rsHours['hours_number']; ?>" />
                <input type="hidden" name="owner" value="<?php echo $_SESSION['MM_Username']; ?>" />
                <input type="hidden" name="MM_update" value="form1" />
                <input type="hidden" name="hours_number" value="<?php echo $row_rsHours['hours_number']; ?>" />
                <br /><center><input type="submit" value="Update Hours" /></center>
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
<div class="tooltipContent" id="sprytooltip28">Time the Pharmacy Stops their <br />
lunch break on Saturday.</div>
<div class="tooltipContent" id="sprytooltip27">Time the Pharmacy Starts their <br />
lunch break on Saturday.</div>
<div class="tooltipContent" id="sprytooltip26">Time the Pharmacy Closes on Saturday.</div>
<div class="tooltipContent" id="sprytooltip25">Time the Pharmacy Opens on Saturday.</div>
<div class="tooltipContent" id="sprytooltip24">Time the Pharmacy Stops their <br />
lunch break on Friday.</div>
<div class="tooltipContent" id="sprytooltip23">Time the Pharmacy Starts their <br />
lunch break on Friday.</div>
<div class="tooltipContent" id="sprytooltip22">Time the Pharmacy Closes on Friday.</div>
<div class="tooltipContent" id="sprytooltip21">Time the Pharmacy Opens on Friday.</div>
<div class="tooltipContent" id="sprytooltip20">Time the Pharmacy Stops their <br />
lunch break on Thursday.</div>
<div class="tooltipContent" id="sprytooltip19">Time the Pharmacy Starts their <br />
lunch break on Thursday.</div>
<div class="tooltipContent" id="sprytooltip18">Time the Pharmacy Closes on Thursday.</div>
<div class="tooltipContent" id="sprytooltip17">Time the Pharmacy Opens on Thursday.</div>
<div class="tooltipContent" id="sprytooltip16">Time the Pharmacy Stops their <br />
lunch break on Wednesday.</div>
<div class="tooltipContent" id="sprytooltip15">Time the Pharmacy Starts their <br />
lunch break on Wednesday.</div>
<div class="tooltipContent" id="sprytooltip14">Time the Pharmacy Closes on Wednesday.</div>
<div class="tooltipContent" id="sprytooltip13">Time the Pharmacy Opens on Wednesday.</div>
<div class="tooltipContent" id="sprytooltip12">Time the Pharmacy Stops their <br />
lunch break on Tuesday.</div>
<div class="tooltipContent" id="sprytooltip11">Time the Pharmacy Starts their <br />
lunch break on Tuesday.</div>
<div class="tooltipContent" id="sprytooltip10">Time the Pharmacy Closes on Tuesday.</div>
<div class="tooltipContent" id="sprytooltip9">Time the Pharmacy Opens on Tuesday.</div>
<div class="tooltipContent" id="sprytooltip8">Time the Pharmacy Stops their <br />
lunch break on Monday.</div>
<div class="tooltipContent" id="sprytooltip7">Time the Pharmacy Starts their <br />
lunch break on Monday.</div>
<div class="tooltipContent" id="sprytooltip6">Time the Pharmacy Closes on Monday.</div>
<div class="tooltipContent" id="sprytooltip5">Time the Pharmacy Opens on Monday.</div>
<div class="tooltipContent" id="sprytooltip4">Time the Pharmacy Stops their <br />
lunch break on Sunday.</div>
<div class="tooltipContent" id="sprytooltip3">Time the Pharmacy Starts their <br />
lunch break on Sunday.</div>
<div class="tooltipContent" id="sprytooltip2">Time the Pharmacy Closes on Sunday.</div>
<div class="tooltipContent" id="sprytooltip1">Time the Pharmacy Opens on Sunday.</div>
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
var sprytooltip6 = new Spry.Widget.Tooltip("sprytooltip6", "#sprytrigger6");
var sprytooltip7 = new Spry.Widget.Tooltip("sprytooltip7", "#sprytrigger7");
var sprytooltip8 = new Spry.Widget.Tooltip("sprytooltip8", "#sprytrigger8");
var sprytooltip9 = new Spry.Widget.Tooltip("sprytooltip9", "#sprytrigger9");
var sprytooltip10 = new Spry.Widget.Tooltip("sprytooltip10", "#sprytrigger10");
var sprytooltip11 = new Spry.Widget.Tooltip("sprytooltip11", "#sprytrigger11");
var sprytooltip12 = new Spry.Widget.Tooltip("sprytooltip12", "#sprytrigger12");
var sprytooltip13 = new Spry.Widget.Tooltip("sprytooltip13", "#sprytrigger13");
var sprytooltip14 = new Spry.Widget.Tooltip("sprytooltip14", "#sprytrigger14");
var sprytooltip15 = new Spry.Widget.Tooltip("sprytooltip15", "#sprytrigger15");
var sprytooltip16 = new Spry.Widget.Tooltip("sprytooltip16", "#sprytrigger16");
var sprytooltip17 = new Spry.Widget.Tooltip("sprytooltip17", "#sprytrigger17");
var sprytooltip18 = new Spry.Widget.Tooltip("sprytooltip18", "#sprytrigger18");
var sprytooltip19 = new Spry.Widget.Tooltip("sprytooltip19", "#sprytrigger19");
var sprytooltip20 = new Spry.Widget.Tooltip("sprytooltip20", "#sprytrigger20");
var sprytooltip21 = new Spry.Widget.Tooltip("sprytooltip21", "#sprytrigger21");
var sprytooltip22 = new Spry.Widget.Tooltip("sprytooltip22", "#sprytrigger22");
var sprytooltip23 = new Spry.Widget.Tooltip("sprytooltip23", "#sprytrigger23");
var sprytooltip24 = new Spry.Widget.Tooltip("sprytooltip24", "#sprytrigger24");
var sprytooltip25 = new Spry.Widget.Tooltip("sprytooltip25", "#sprytrigger25");
var sprytooltip26 = new Spry.Widget.Tooltip("sprytooltip26", "#sprytrigger26");
var sprytooltip27 = new Spry.Widget.Tooltip("sprytooltip27", "#sprytrigger27");
var sprytooltip28 = new Spry.Widget.Tooltip("sprytooltip28", "#sprytrigger28");
</script>
</body>
</html>
<?php
mysql_free_result($rsHours);

mysql_free_result($rsPharmacyName);

mysql_free_result($rsHoursMenu);

mysql_free_result($rsHoursMenu2);

mysql_free_result($rsHoursMenu3);

mysql_free_result($rsHoursMenu4);

mysql_free_result($rsHoursMenu5);

mysql_free_result($rsHoursMenu6);

mysql_free_result($rsHoursMenu7);

mysql_free_result($rsHoursMenu8);

mysql_free_result($rsHoursMenu9);

mysql_free_result($rsHoursMenu10);

mysql_free_result($rsHoursMenu11);

mysql_free_result($rsHoursMenu12);

mysql_free_result($rsHoursMenu13);

mysql_free_result($rsHoursMenu14);

mysql_free_result($rsHoursMenu15);

mysql_free_result($rsHoursMenu16);

mysql_free_result($rsHoursMenu17);

mysql_free_result($rsHoursMenu18);

mysql_free_result($rsHoursMenu19);

mysql_free_result($rsHoursMenu20);

mysql_free_result($rsHoursMenu21);

mysql_free_result($rsHoursMenu22);

mysql_free_result($rsHoursMenu23);

mysql_free_result($rsHoursMenu24);

mysql_free_result($rsHoursMenu25);

mysql_free_result($rsHoursMenu26);

mysql_free_result($rsHoursMenu27);

mysql_free_result($rsHoursMenu28);

?>
