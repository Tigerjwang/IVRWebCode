<?php require_once('Connections/symagoRx.php'); ?>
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

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsStartYear = "SELECT * FROM symagorx_years_menu";
$rsStartYear = mysql_query($query_rsStartYear, $symagoRx) or die(mysql_error());
$row_rsStartYear = mysql_fetch_assoc($rsStartYear);
$totalRows_rsStartYear = mysql_num_rows($rsStartYear);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsStartMonth = "SELECT * FROM symagorx_months_menu";
$rsStartMonth = mysql_query($query_rsStartMonth, $symagoRx) or die(mysql_error());
$row_rsStartMonth = mysql_fetch_assoc($rsStartMonth);
$totalRows_rsStartMonth = mysql_num_rows($rsStartMonth);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsStartDay = "SELECT * FROM symagorx_days_menu";
$rsStartDay = mysql_query($query_rsStartDay, $symagoRx) or die(mysql_error());
$row_rsStartDay = mysql_fetch_assoc($rsStartDay);
$totalRows_rsStartDay = mysql_num_rows($rsStartDay);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsEndYear = "SELECT * FROM symagorx_years_menu";
$rsEndYear = mysql_query($query_rsEndYear, $symagoRx) or die(mysql_error());
$row_rsEndYear = mysql_fetch_assoc($rsEndYear);
$totalRows_rsEndYear = mysql_num_rows($rsEndYear);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsEndMonth = "SELECT * FROM symagorx_months_menu";
$rsEndMonth = mysql_query($query_rsEndMonth, $symagoRx) or die(mysql_error());
$row_rsEndMonth = mysql_fetch_assoc($rsEndMonth);
$totalRows_rsEndMonth = mysql_num_rows($rsEndMonth);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsEndDay = "SELECT * FROM symagorx_days_menu";
$rsEndDay = mysql_query($query_rsEndDay, $symagoRx) or die(mysql_error());
$row_rsEndDay = mysql_fetch_assoc($rsEndDay);
$totalRows_rsEndDay = mysql_num_rows($rsEndDay);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacies = "SELECT pharmacy_name, pharmacy_ncpdpId FROM symagorx_dnis";
$rsPharmacies = mysql_query($query_rsPharmacies, $symagoRx) or die(mysql_error());
$row_rsPharmacies = mysql_fetch_assoc($rsPharmacies);
$totalRows_rsPharmacies = mysql_num_rows($rsPharmacies);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsListType = "SELECT * FROM symagorx_outdial_listtype";
$rsListType = mysql_query($query_rsListType, $symagoRx) or die(mysql_error());
$row_rsListType = mysql_fetch_assoc($rsListType);
$totalRows_rsListType = mysql_num_rows($rsListType);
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
			<h1 class="title">Outbound call records report</h1>
			<div class="entry">
			  <p>Report that displays each outbound call.</p>
			</div>
			
		</div>
			<div class="post">
			<h2 class="title">&nbsp;</h2>
			<div class="entry">
			  
			  <form id="form1" method="post" action="outboundCallRecordsReportView.php">
			    <center><table width="75%" border="0">
			      <tr>
			        <td align="right">Pharmacy:</td>
			        <td align="left"><label for="pharmacy"></label>
			          <select name="pharmacy" id="pharmacy">
			            <option value="ALL">ALL</option>
			            <?php
do {  
?>
<option value="<?php echo $row_rsPharmacies['pharmacy_ncpdpId']?>"><?php echo $row_rsPharmacies['pharmacy_name']?></option>
			            <?php
} while ($row_rsPharmacies = mysql_fetch_assoc($rsPharmacies));
  $rows = mysql_num_rows($rsPharmacies);
  if($rows > 0) {
      mysql_data_seek($rsPharmacies, 0);
	  $row_rsPharmacies = mysql_fetch_assoc($rsPharmacies);
  }
?>
                    </select>
		            </td>
		          </tr>
			      <tr>
			        <td align="right">List Type:</td>
			        <td align="left"><label for="listType"></label>
			          <select name="listType" id="listType">
			            <option value="ALL" <?php if (!(strcmp("ALL", $row_rsListType['list_type']))) {echo "selected=\"selected\"";} ?>>ALL</option>
			            <?php
do {  
?>
			            <option value="<?php echo $row_rsListType['list_type']?>"<?php if (!(strcmp($row_rsListType['list_type'], $row_rsListType['list_type']))) {echo "selected=\"selected\"";} ?>><?php echo $row_rsListType['list_common_name']?></option>
			            <?php
} while ($row_rsListType = mysql_fetch_assoc($rsListType));
  $rows = mysql_num_rows($rsListType);
  if($rows > 0) {
      mysql_data_seek($rsListType, 0);
	  $row_rsListType = mysql_fetch_assoc($rsListType);
  }
?>
                    </select></td>
		          </tr>
			      <tr>
			        <td align="right">report view: </td>
			        <td align="left"><label for="reportType"></label>
			          <select name="reportType" id="reportType">
			            <option value="grid" selected="selected">grid</option>
</select></td>
		          </tr>
			      <tr>
			        <td align="right">report start date (yyyy-mm-dd):		            </td>
			        <td align="left"><select name="startYear" id="startYear">
			          <?php
do {  
?>
			          <option value="<?php echo $row_rsStartYear['year_value']?>"<?php if (!(strcmp($row_rsStartYear['year_value'], date('Y')))) {echo "selected=\"selected\"";} ?>><?php echo $row_rsStartYear['year_label']?></option>
			          <?php
} while ($row_rsStartYear = mysql_fetch_assoc($rsStartYear));
  $rows = mysql_num_rows($rsStartYear);
  if($rows > 0) {
      mysql_data_seek($rsStartYear, 0);
	  $row_rsStartYear = mysql_fetch_assoc($rsStartYear);
  }
?>
			          </select>
-
<label for="startMonth2"></label>
<select name="startMonth" id="startMonth2">
  <?php
do {  
?>
  <option value="<?php echo $row_rsStartMonth['month_value']?>"<?php if (!(strcmp($row_rsStartMonth['month_value'], date('m')))) {echo "selected=\"selected\"";} ?>><?php echo $row_rsStartMonth['month_label']?></option>
  <?php
} while ($row_rsStartMonth = mysql_fetch_assoc($rsStartMonth));
  $rows = mysql_num_rows($rsStartMonth);
  if($rows > 0) {
      mysql_data_seek($rsStartMonth, 0);
	  $row_rsStartMonth = mysql_fetch_assoc($rsStartMonth);
  }
?>
</select>
-
<label for="startDay"></label>
<select name="startDay" id="startDay">
  <?php
do {  
?>
  <option value="<?php echo $row_rsStartDay['day_value']?>"<?php if (!(strcmp($row_rsStartDay['day_value'], date('d')))) {echo "selected=\"selected\"";} ?>><?php echo $row_rsStartDay['day_label']?></option>
  <?php
} while ($row_rsStartDay = mysql_fetch_assoc($rsStartDay));
  $rows = mysql_num_rows($rsStartDay);
  if($rows > 0) {
      mysql_data_seek($rsStartDay, 0);
	  $row_rsStartDay = mysql_fetch_assoc($rsStartDay);
  }
?>
</select></td>
		          </tr>
			      <tr>
			        <td align="right">report end date (yyyy-mm-dd):</td>
			        <td align="left"><label for="endYear"></label>
                      <select name="endYear" id="endYear">
                        <?php
do {  
?>
                        <option value="<?php echo $row_rsEndYear['year_value']?>"<?php if (!(strcmp($row_rsEndYear['year_value'], date('Y')))) {echo "selected=\"selected\"";} ?>><?php echo $row_rsEndYear['year_label']?></option>
                        <?php
} while ($row_rsEndYear = mysql_fetch_assoc($rsEndYear));
  $rows = mysql_num_rows($rsEndYear);
  if($rows > 0) {
      mysql_data_seek($rsEndYear, 0);
	  $row_rsEndYear = mysql_fetch_assoc($rsEndYear);
  }
?>
                      </select>
-
<label for="endMonth"></label>
<select name="endMonth" id="endMonth">
  <?php
do {  
?>
  <option value="<?php echo $row_rsEndMonth['month_value']?>"<?php if (!(strcmp($row_rsEndMonth['month_value'], date('m')))) {echo "selected=\"selected\"";} ?>><?php echo $row_rsEndMonth['month_label']?></option>
  <?php
} while ($row_rsEndMonth = mysql_fetch_assoc($rsEndMonth));
  $rows = mysql_num_rows($rsEndMonth);
  if($rows > 0) {
      mysql_data_seek($rsEndMonth, 0);
	  $row_rsEndMonth = mysql_fetch_assoc($rsEndMonth);
  }
?>
</select>
-
<label for="endDay"></label>
<select name="endDay" id="endDay">
  <?php
do {  
?>
  <option value="<?php echo $row_rsEndDay['day_value']?>"<?php if (!(strcmp($row_rsEndDay['day_value'], date('d')))) {echo "selected=\"selected\"";} ?>><?php echo $row_rsEndDay['day_label']?></option>
  <?php
} while ($row_rsEndDay = mysql_fetch_assoc($rsEndDay));
  $rows = mysql_num_rows($rsEndDay);
  if($rows > 0) {
      mysql_data_seek($rsEndDay, 0);
	  $row_rsEndDay = mysql_fetch_assoc($rsEndDay);
  }
?>
</select></td>
		          </tr>
		        </table>
			      <p>
		           </p>                 
			          
			            <input type="submit" name="submit" id="submit" value="Create Report" />
	              
			     
			    </center>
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
mysql_free_result($rsStartYear);

mysql_free_result($rsStartMonth);

mysql_free_result($rsStartDay);

mysql_free_result($rsEndYear);

mysql_free_result($rsEndMonth);

mysql_free_result($rsEndDay);

mysql_free_result($rsPharmacies);

mysql_free_result($rsListType);
?>
