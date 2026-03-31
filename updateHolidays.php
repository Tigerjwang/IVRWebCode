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
$pharmacyNumber = $_GET['pharmacyNumber'];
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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO symagorx_holiday (pharmacy_number, owner, holiday_date, holiday_description, holiday_start, holiday_stop) VALUES (%s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['pharmacy_number'], "int"),
                       GetSQLValueString($_POST['owner'], "text"),
                       GetSQLValueString($_POST['holiday_date'], "text"),
                       GetSQLValueString($_POST['holiday_description'], "text"),
                       GetSQLValueString($_POST['holidayOpenTime'], "text"),
                       GetSQLValueString($_POST['holidayCloseTime'], "text"));

  mysql_select_db($database_symagoRx, $symagoRx);
  $Result1 = mysql_query($insertSQL, $symagoRx) or die(mysql_error());

  $insertGoTo = "confirmation.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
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

$colname_rsHolidays = "-1";
if (isset($_GET['pharmacyNumber'])) {
  $colname_rsHolidays = $_GET['pharmacyNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHolidays = sprintf("SELECT * FROM symagorx_holiday WHERE pharmacy_number = %s ORDER BY holiday_date asc", GetSQLValueString($colname_rsHolidays, "int"));
$rsHolidays = mysql_query($query_rsHolidays, $symagoRx) or die(mysql_error());
$row_rsHolidays = mysql_fetch_assoc($rsHolidays);
$totalRows_rsHolidays = mysql_num_rows($rsHolidays);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu1 = "SELECT * FROM symagorx_hours_menu ORDER BY hour_value ASC";
$rsHoursMenu1 = mysql_query($query_rsHoursMenu1, $symagoRx) or die(mysql_error());
$row_rsHoursMenu1 = mysql_fetch_assoc($rsHoursMenu1);
$totalRows_rsHoursMenu1 = mysql_num_rows($rsHoursMenu1);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoursMenu2 = "SELECT * FROM symagorx_hours_menu ORDER BY hour_value ASC";
$rsHoursMenu2 = mysql_query($query_rsHoursMenu2, $symagoRx) or die(mysql_error());
$row_rsHoursMenu2 = mysql_fetch_assoc($rsHoursMenu2);
$totalRows_rsHoursMenu2 = mysql_num_rows($rsHoursMenu2);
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

<link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
	<script src="//code.jquery.com/jquery-1.10.2.js"></script>
	<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
	<link rel="stylesheet" href="/resources/demos/style.css">
	<script>
		$(function() 
		{
			$('#datepicker').datepicker({ dateFormat: 'mmdd' }).val();
		});


	</script>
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
			<h1 class="title"><?php echo $row_rsPharmacyName['pharmacy_name']; ?> holidays</h1>
			<div class="entry">
			  <p>Each holiday for the pharmacy is listed below. To modify the holiday, click on the holiday name. To add a new holiday enter the holiday information below.</p>
			</div>
			<div class="meta">
              <table width="80%" border="0" align="center">
                <tr>
                  
                  <th align="center">Holiday <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></th>
                  <th align="center">Holiday Date <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></th>
                </tr>
                <?php do { ?>
                  <tr>
                    <td align="center"><?php echo $row_rsHolidays['holiday_description']; ?></td>
                    <td align="center"><a href="modifyHoliday.php?holidayNumber=<?php echo $row_rsHolidays['holiday_number']; ?>"><?php echo $row_rsHolidays['holiday_date']; ?></a></td>
                  </tr>
                  <?php } while ($row_rsHolidays = mysql_fetch_assoc($rsHolidays)); ?>
              </table>
              <p>&nbsp;</p>
              <p>&nbsp;</p>
              <form action="<?php echo $editFormAction; ?>" method="post" id="form1">
                <table align="center">
                  <tr valign="baseline">
                    <th align="right">Holiday:</th>
                    <td><span id="sprytextfield2">
                    <input type="text" name="holiday_description" value="" size="32" />
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /><span class="textfieldRequiredMsg">Required.</span><span class="textfieldMinCharsMsg">3-30 Characters.</span><span class="textfieldMaxCharsMsg">3-30 Characters.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Holiday Date:</th>
                    <td><span id="sprytextfield1">
                      <input type="text" name="holiday_date" id="datepicker" value="" size="4" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Invalid Format.</span><span class="textfieldMinCharsMsg">4 Digits.</span><span class="textfieldMaxCharsMsg">4 Digits.</span></span> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Open:</th>
                    <td><label for="holidayOpenTime"></label>
                      <select name="holidayOpenTime" id="holidayOpenTime">
                        <?php
do {  
?>
                        <option value="<?php echo $row_rsHoursMenu1['hour_value']?>"><?php echo $row_rsHoursMenu1['hour_label']?></option>
                        <?php
} while ($row_rsHoursMenu1 = mysql_fetch_assoc($rsHoursMenu1));
  $rows = mysql_num_rows($rsHoursMenu1);
  if($rows > 0) {
      mysql_data_seek($rsHoursMenu1, 0);
	  $row_rsHoursMenu1 = mysql_fetch_assoc($rsHoursMenu1);
  }
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Close:</th>
                    <td><label for="holidayCloseTime"></label>
                      <select name="holidayCloseTime" id="holidayCloseTime">
                        <?php
do {  
?>
                        <option value="<?php echo $row_rsHoursMenu2['hour_value']?>"><?php echo $row_rsHoursMenu2['hour_label']?></option>
                        <?php
} while ($row_rsHoursMenu2 = mysql_fetch_assoc($rsHoursMenu2));
  $rows = mysql_num_rows($rsHoursMenu2);
  if($rows > 0) {
      mysql_data_seek($rsHoursMenu2, 0);
	  $row_rsHoursMenu2 = mysql_fetch_assoc($rsHoursMenu2);
  }
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger6" /></td>
                  </tr>
                </table>
                <input type="hidden" name="pharmacy_number" value="<?php echo $pharmacyNumber; ?>" />
                <input type="hidden" name="owner" value="<?php echo $_SESSION['MM_Username']; ?>" />
                <input type="hidden" name="MM_insert" value="form1" />
                <br />
                <center><input type="submit" value="Create Holiday" /></center>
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
<div class="tooltipContent" id="sprytooltip6">This can be used if the pharmacy is open <br />for a period of time during a holiday.<br />If the pharmacy is closed all<br />day for the holiday then this<br />should be set to 00:00</div>
<div class="tooltipContent" id="sprytooltip5">This can be used if the pharmacy is open <br />
for a period of time during a holiday.<br />If the pharmacy is closed all<br />day for the holiday then this<br />should be set to 00:00</div>
<div class="tooltipContent" id="sprytooltip4">Holiday Description.</div>
<div class="tooltipContent" id="sprytooltip3">Date of Holiday MMDD.</div>
<div class="tooltipContent" id="sprytooltip2">Date of Holiday MMDD.</div>
<div class="tooltipContent" id="sprytooltip1">Name of Pharmacy.</div>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<script type="text/javascript">
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "none", {minChars:3, maxChars:30});
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger1");
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger2");
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger3");
var sprytooltip4 = new Spry.Widget.Tooltip("sprytooltip4", "#sprytrigger4");
var sprytooltip5 = new Spry.Widget.Tooltip("sprytooltip5", "#sprytrigger5");
var sprytooltip6 = new Spry.Widget.Tooltip("sprytooltip6", "#sprytrigger6");
</script>
</body>
</html>
<?php
mysql_free_result($rsPharmacyName);

mysql_free_result($rsHolidays);

mysql_free_result($rsHoursMenu1);

mysql_free_result($rsHoursMenu2);
?>
