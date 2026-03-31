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
$holidayNumber = $_GET['holidayNumber'];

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

$colname_rsHoliday = "-1";
if (isset($_GET['holidayNumber'])) {
  $colname_rsHoliday = $_GET['holidayNumber'];
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoliday = sprintf("SELECT pharmacy_number, holiday_description FROM symagorx_holiday WHERE holiday_number = %s", GetSQLValueString($colname_rsHoliday, "int"));
$rsHoliday = mysql_query($query_rsHoliday, $symagoRx) or die(mysql_error());
$row_rsHoliday = mysql_fetch_assoc($rsHoliday);
$colname_rsHoliday = "-1";
if (isset($holidayNumber)) {
  $colname_rsHoliday = $holidayNumber;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHoliday = sprintf("SELECT symagorx_holiday.pharmacy_number, symagorx_holiday.holiday_description, symagorx_dnis.pharmacy_name FROM symagorx_holiday LEFT JOIN symagorx_dnis ON symagorx_holiday.pharmacy_number = symagorx_dnis.pharmacy_number WHERE holiday_number = %s", GetSQLValueString($colname_rsHoliday, "int"));
$rsHoliday = mysql_query($query_rsHoliday, $symagoRx) or die(mysql_error());
$row_rsHoliday = mysql_fetch_assoc($rsHoliday);
$totalRows_rsHoliday = mysql_num_rows($rsHoliday);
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
			<h1 class="title">delete holiday for <?php echo $row_rsHoliday['pharmacy_name']; ?></h1>
			<div class="entry">
            <?php
			  if ($holidayNumber != '')
				  	{
					mysql_select_db($database_symagoRx, $symagoRx);	
					$query_sql4 = "DELETE FROM symagorx_holiday  WHERE holiday_number = $holidayNumber;";
					//echo $query_sql4;
					$result4 = mysql_query($query_sql4, $symagoRx) or die (mysql_error());	
					if(!$result4)
						{
						echo "The holiday could not be deleted!";
						}
					else
						{
			  			echo "The holiday has been deleted!";
						}
					}
				else
					{
						echo "Please try selecting a holiday first.";	
					}
                    ?>
			</div>
			<div class="meta">
				
			</div>
		</div>
		
	</div>
	<!-- end content -->
	<!-- start sidebar -->
  <?php require 'sidebar.php';?>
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
</body>
</html>
<?php
mysql_free_result($rsHoliday);
?>
