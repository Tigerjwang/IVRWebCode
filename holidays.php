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

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHolidays = "SELECT DISTINCT symagoRx_holiday.pharmacy_number as pharmacyNumber, count(*) as pharmacyHolidays, symagoRx_dnis.pharmacy_name FROM symagoRx_holiday LEFT JOIN symagoRx_dnis on symagoRx_holiday.pharmacy_number = symagoRx_dnis.pharmacy_number GROUP BY pharmacyNumber ORDER BY pharmacy_Name ASC;";
$rsHolidays = mysql_query($query_rsHolidays, $symagoRx) or die(mysql_error());
$row_rsHolidays = mysql_fetch_assoc($rsHolidays);
$totalRows_rsHolidays = mysql_num_rows($rsHolidays);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacies = "SELECT pharmacy_number, pharmacy_name FROM symagorx_dnis";
$rsPharmacies = mysql_query($query_rsPharmacies, $symagoRx) or die(mysql_error());
$row_rsPharmacies = mysql_fetch_assoc($rsPharmacies);
$totalRows_rsPharmacies = mysql_num_rows($rsPharmacies);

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
<link href="SpryAssets/SpryTooltip.css" rel="stylesheet" type="text/css" />
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryTooltip.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>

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
			<h1 class="title">holidays</h1>
			<div class="entry">
			  <p>Below are the number of holidays for each pharmacy. You can modify the holidays by clicking the pharmacy name.</p>
			</div>
			<div class="meta">
              <table width="80%" border="0" align="center">
                <tr>
                  <th>Pharmacy <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></th>
                  <th>Holidays <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></th>
                </tr>
                <?php do { ?>
                  <tr>
                    <td align="center"><a href="updateHolidays.php?pharmacyNumber=<?php echo $row_rsHolidays['pharmacyNumber']; ?>"><?php echo $row_rsHolidays['pharmacy_name']; ?></a></td>
                    <td align="center"><?php echo $row_rsHolidays['pharmacyHolidays']; ?></td>
                </tr>
                  <?php } while ($row_rsHolidays = mysql_fetch_assoc($rsHolidays)); ?>
              </table>
              <p>&nbsp;</p>
              <p>&nbsp;</p><form action="<?php echo $editFormAction; ?>" method="post" id="form1">
  <table width="60%" align="center">
    <tr valign="baseline">
      <th align="right">Pharmacy:</th>
      <td><select name="pharmacy_number">
        <?php 
do {  
?>
        <option value="<?php echo $row_rsPharmacies['pharmacy_number']?>" ><?php echo $row_rsPharmacies['pharmacy_name']?></option>
        <?php
} while ($row_rsPharmacies = mysql_fetch_assoc($rsPharmacies));
?>
      </select>
        <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></td>
    </tr>
    <tr> </tr>
    <tr valign="baseline">
      <th align="right">Date:</th>
      <td><span id="sprytextfield1">
      <input name="holiday_date" type="text" id="datepicker" value="" size="4" maxlength="4" />
      <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMinCharsMsg">MMDD.</span><span class="textfieldMaxCharsMsg">MMDD.</span><span class="textfieldInvalidFormatMsg">Invalid format. MMDD</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /></td>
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
        <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger6" /></td>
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
        <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger7" /></td>
    </tr>
    <tr valign="baseline">
      <th align="right">Holiday:</th>
      <td><span id="sprytextfield2">
      <input type="text" name="holiday_description" value="" size="32" />
      <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMaxCharsMsg">30 Characters Max.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" /></td>
    </tr>
    </table>
  <input type="hidden" name="owner" value="<?php echo $_SESSION['MM_Username'];  ?>" />
  <input type="hidden" name="MM_insert" value="form1" />
  <br /><center><input type="submit" value="Create Holiday" /></center>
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
<div class="tooltipContent" id="sprytooltip7">This can be used if the pharmacy is open <br />for a period of time during a holiday.<br />If the pharmacy is closed all<br />day for the holiday then this<br />should be set to 00:00</div>
<div class="tooltipContent" id="sprytooltip6">This can be used if the pharmacy is open <br />for a period of time during a holiday.<br />If the pharmacy is closed all<br />day for the holiday then this<br />should be set to 00:00</div>
<div class="tooltipContent" id="sprytooltip5">Holiday Description.</div>
<div class="tooltipContent" id="sprytooltip4">Month and Day of the Holiday.</div>
<div class="tooltipContent" id="sprytooltip3">Name of the Pharmacy.</div>
<div class="tooltipContent" id="sprytooltip2">Number of Holidays defined<br />for the Pharmacy.</div>
<div class="tooltipContent" id="sprytooltip1">Name of the Pharmacy.</div>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->

<p>&nbsp;</p>
<script type="text/javascript">
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger1");
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger2");
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "integer", {minChars:4, maxChars:4});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "none", {maxChars:30});
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger3");
var sprytooltip4 = new Spry.Widget.Tooltip("sprytooltip4", "#sprytrigger4");
var sprytooltip5 = new Spry.Widget.Tooltip("sprytooltip5", "#sprytrigger5");
var sprytooltip6 = new Spry.Widget.Tooltip("sprytooltip6", "#sprytrigger6");
var sprytooltip7 = new Spry.Widget.Tooltip("sprytooltip7", "#sprytrigger7");
</script>
</body>
</html>
<?php
mysql_free_result($rsHolidays);

mysql_free_result($rsPharmacies);

mysql_free_result($rsHoursMenu1);

mysql_free_result($rsHoursMenu2);
?>
