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
  $updateSQL = sprintf("UPDATE symagorx_holiday SET owner=%s, holiday_date=%s, holiday_description=%s, holiday_start=%s, holiday_stop=%s WHERE holiday_number=%s",
                       GetSQLValueString($_POST['owner'], "text"),
                       GetSQLValueString($_POST['holiday_date'], "text"),
                       GetSQLValueString($_POST['holiday_description'], "text"),
                       GetSQLValueString($_POST['holidayOpenTime'], "text"),
                       GetSQLValueString($_POST['holidayCloseTime'], "text"),
                       GetSQLValueString($_POST['holiday_number'], "int"));

  mysql_select_db($database_symagoRx, $symagoRx);
  $Result1 = mysql_query($updateSQL, $symagoRx) or die(mysql_error());

  $updateGoTo = "confirmation.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$colname_rsHoliday = "-1";
if (isset($_GET['holidayNumber'])) {
  $colname_rsHoliday = $_GET['holidayNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoliday = sprintf("SELECT symagorx_holiday.pharmacy_number,symagorx_holiday.holiday_start, symagorx_holiday.holiday_stop, symagorx_holiday.holiday_number, symagorx_holiday.holiday_date, symagorx_holiday.holiday_description, symagoRx_dnis.pharmacy_name FROM symagorx_holiday LEFT JOIN symagoRx_dnis on symagoRx_holiday.pharmacy_number = symagoRx_dnis.pharmacy_number WHERE holiday_number = %s", GetSQLValueString($colname_rsHoliday, "int"));
$rsHoliday = mysql_query($query_rsHoliday, $symagoRx) or die(mysql_error());
$row_rsHoliday = mysql_fetch_assoc($rsHoliday);
$totalRows_rsHoliday = mysql_num_rows($rsHoliday);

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

<link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
	<script src="//code.jquery.com/jquery-1.10.2.js"></script>
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
	<script src="SpryAssets/SpryTooltip.js" type="text/javascript"></script>
	<link rel="stylesheet" href="/resources/demos/style.css">
	<link href="SpryAssets/SpryTooltip.css" rel="stylesheet" type="text/css" />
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
			<h1 class="title">&nbsp;<?php echo $row_rsHoliday['pharmacy_name']; ?> - <?php echo $row_rsHoliday['holiday_description']; ?></h1>
			<div class="entry">
			  <p>You can modify the data below or you can delete the holiday.</p>
			</div>
			<div class="meta">
			  
			  <p>&nbsp;</p>
              <form action="<?php echo $editFormAction; ?>" method="post" id="form1">
                <table width="80%" align="center">
                  <tr valign="baseline">
                    <th align="right">Holiday:</th>
                    <td><input type="text" name="holiday_description" value="<?php echo htmlentities($row_rsHoliday['holiday_description'], ENT_COMPAT, 'utf-8'); ?>" size="32" />
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Holiday Date:</th>
                    <td><input type="text" name="holiday_date" id="datepicker" value="<?php echo htmlentities($row_rsHoliday['holiday_date'], ENT_COMPAT, 'utf-8'); ?>" size="4" />
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Open:</th>
                    <td><label for="holidayOpenTime"></label>
                      <select name="holidayOpenTime" id="holidayOpenTime">
                        <?php
do {  
?>
                        <option value="<?php echo $row_rsHoursMenu1['hour_value']?>"<?php if (!(strcmp($row_rsHoursMenu1['hour_value'], $row_rsHoliday['holiday_start']))) {echo "selected=\"selected\"";} ?>><?php echo $row_rsHoursMenu1['hour_label']?></option>
                        <?php
} while ($row_rsHoursMenu1 = mysql_fetch_assoc($rsHoursMenu1));
  $rows = mysql_num_rows($rsHoursMenu1);
  if($rows > 0) {
      mysql_data_seek($rsHoursMenu1, 0);
	  $row_rsHoursMenu1 = mysql_fetch_assoc($rsHoursMenu1);
  }
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></td>
                  </tr>
                  <tr valign="baseline">
                    <th align="right">Close:</th>
                    <td><label for="holidayCloseTime"></label>
                      <select name="holidayCloseTime" id="holidayCloseTime">
                        <?php
do {  
?>
                        <option value="<?php echo $row_rsHoursMenu2['hour_value']?>"<?php if (!(strcmp($row_rsHoursMenu2['hour_value'], $row_rsHoliday['holiday_stop']))) {echo "selected=\"selected\"";} ?>><?php echo $row_rsHoursMenu2['hour_label']?></option>
                        <?php
} while ($row_rsHoursMenu2 = mysql_fetch_assoc($rsHoursMenu2));
  $rows = mysql_num_rows($rsHoursMenu2);
  if($rows > 0) {
      mysql_data_seek($rsHoursMenu2, 0);
	  $row_rsHoursMenu2 = mysql_fetch_assoc($rsHoursMenu2);
  }
?>
                    </select>
                    <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></td>
                  </tr>
                </table>
                <p>
                  <input type="hidden" name="holiday_number" value="<?php echo $row_rsHoliday['holiday_number']; ?>" />
                  <input type="hidden" name="owner" value="<?php echo $_SESSION['MM_Username']; ?>" />
                  <input type="hidden" name="MM_update" value="form1" />
                  <input type="hidden" name="holiday_number" value="<?php echo $row_rsHoliday['holiday_number']; ?>" />
                </p>
                <p><br />
                  <center>
                    <input type="submit" value="Update Holiday" />
                  </center>
                </p>
              </form>
              <p>&nbsp;</p>
              <br />
              <form id="form2" method="post" action="deleteHoliday.php?holidayNumber=<?php echo $row_rsHoliday['holiday_number']; ?>">
                <center><input type="submit" onclick="return confirm('Are you sure you want to delete this holiday?')" name="delete" id="delete" value="Delete Holiday" /></center>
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
<div class="tooltipContent" id="sprytooltip4">Holiday Description.</div>
<div class="tooltipContent" id="sprytooltip3">Date of Holiday, MMDD.</div>
<div class="tooltipContent" id="sprytooltip2">This can be used if the pharmacy is open <br />
for a period of time during a holiday.<br />If the pharmacy is closed all<br />day for the holiday then this<br />should be set to 00:00</div>
<div class="tooltipContent" id="sprytooltip1">This can be used if the pharmacy is open <br />
for a period of time during a holiday.<br />If the pharmacy is closed all<br />day for the holiday then this<br />should be set to 00:00</div>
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
</script>
</body>
</html>
<?php
mysql_free_result($rsHoliday);

mysql_free_result($rsHoursMenu1);

mysql_free_result($rsHoursMenu2);
?>
