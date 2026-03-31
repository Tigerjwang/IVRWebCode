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
$pharmacyNumber = $_POST['pharmacyNumber']; 
$pharmacyNCPDPID = $_POST['pharmacyNCPDPID'];
$pharmacyMsgNumber = $_POST['pharmacyMsgNumber'];
$pharmacyHoursMsgNumber = $_POST['pharmacyHoursMsgNumber'];
$pharmacyDNIS1 = $_POST['pharmacyDNIS1'];
$pharmacyDNIS2 = $_POST['pharmacyDNIS2'];
$PharmacyDeliveryOption = $_POST['PharmacyDeliveryOption'];
$pharmacyPatientNumber = $_POST['pharmacyPatientNumber'];
$pharmacyPatientNumberClosed = $_POST['pharmacyPatientNumberClosed'];
$pharmacyPhysicianNumber = $_POST['pharmacyPhysicianNumber'];
$pharmacyPhysicianNumberClosed = $_POST['pharmacyPhysicianNumberClosed'];
$pharmacyMailOrderNumber = $_POST['pharmacyMailOrderNumber'];
$pharmacyMailOrderNumberClosed = $_POST['pharmacyMailOrderNumberClosed'];
$pharmacyDeliveryNumber = $_POST['pharmacyDeliveryNumber'];
$pharmacyDeliveryNumberClosed = $_POST['pharmacyDeliveryNumberClosed'];
$pharmacyPrefix = $_POST['pharmacyPrefix'];
$pharmacyHoursOption = $_POST['pharmacyHoursOption'];
$owner = $_SESSION['MM_Username'];
$tooSoonPercentage = $_POST['tooSoonPercentage'];
$refillRxPlayback = $_POST['refillRxPlayback'];
$statusRxPlayback = $_POST['statusRxPlayback'];
$lastNameVerification = $_POST['lastNameVerification'];
$sendExpiredToPMS = $_POST['sendExpiredToPMS'];
$sendNoRefillsToPMS = $_POST['sendNoRefillsToPMS'];
$sendC2DrugsToPMS = $_POST['sendC2DrugsToPMS'];
$refillMRNValidation = $_POST['refillMRNValidation'];
$refillMRNPlayback = $_POST['refillMRNPlayback'];
$statusMRNValidation = $_POST['statusMRNValidation'];
$statusMRNPlayback = $_POST['statusMRNPlayback'];
$MRNminLength = $_POST['MRNminLength'];
$MRNmaxLength = $_POST['MRNmaxLength'];
$multipleLanguages = $_POST['multipleLanguages'];
$legacyQueueEnabled = $_POST['legacyQueueEnabled'];
$legacyQueueCallbackNumber = $_POST['legacyQueueCallbackNumber'];
$pickupLogicMethod = $_POST['pickupLogicMethod'];
$pickupLogicHoursBeforeOpen = $_POST['pickupLogicHoursBeforeOpen'];
$pickupLogicHoursAfterOpen = $_POST['pickupLogicHoursAfterOpen'];
$holidayPlayback = $_POST['holidayPlayback'];

//do this for any INT disabled options
if($PharmacyDeliveryOption != 1 || $PharmacyDeliveryOption != 0)
	$PharmacyDeliveryOption = 0;
	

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

$colname_rsPharmacy = "-1";
if (isset($pharmacyNumber)) {
  $colname_rsPharmacy = $pharmacyNumber;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacy = sprintf("SELECT * FROM symagorx_dnis WHERE pharmacy_number = %s", GetSQLValueString($colname_rsPharmacy, "int"));
$rsPharmacy = mysql_query($query_rsPharmacy, $symagoRx) or die(mysql_error());
$row_rsPharmacy = mysql_fetch_assoc($rsPharmacy);
$totalRows_rsPharmacy = mysql_num_rows($rsPharmacy);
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
			<h1 class="title"><?php echo $row_rsPharmacy['pharmacy_name']; ?> update</h1>
			<div class="entry">
			  <p><?php 
			  if ($pharmacyNumber != '')
				  	{
					mysql_select_db($database_symagoRx, $symagoRx);	
					
					$query_sql4 = "UPDATE symagorx_dnis set pharmacy_ncpdpid = '$pharmacyNCPDPID', pharmacy_name_msg = '$pharmacyMsgNumber', pharmacy_hours_msg = '$pharmacyHoursMsgNumber', dnis_1 = '$pharmacyDNIS1', dnis_2 = '$pharmacyDNIS2', delivery_option = $PharmacyDeliveryOption, patient_transfer = '$pharmacyPatientNumber', patient_transfer_closed = '$pharmacyPatientNumberClosed', physician_transfer = '$pharmacyPhysicianNumber', physician_transfer_closed = '$pharmacyPhysicianNumberClosed', mail_order_transfer = '$pharmacyMailOrderNumber', mail_order_transfer_closed = '$pharmacyMailOrderNumberClosed', delivery_transfer = '$pharmacyDeliveryNumber', delivery_transfer_closed = '$pharmacyDeliveryNumberClosed', pharmacy_prefix = '$pharmacyPrefix', pharmacy_hours_location_menu_option = '$pharmacyHoursOption', owner = '$owner', RxTooSoonPercentage = $tooSoonPercentage, refillRxPlayback = $refillRxPlayback, statusRxPlayback = $statusRxPlayback, lastNameVerification = $lastNameVerification, sendExpiredToPMS = $sendExpiredToPMS, sendNoRefillsToPMS = $sendNoRefillsToPMS, refillMRNValidation = $refillMRNValidation, refillMRNPlayback = $refillMRNPlayback, statusMRNValidation = $statusMRNValidation, statusMRNPlayback = $statusMRNPlayback, MRNminLength = $MRNminLength, MRNmaxLength = $MRNmaxLength, multipleLanguages = $multipleLanguages, legacyQueueEnabled = $legacyQueueEnabled, sendC2DrugsToPMS = $sendC2DrugsToPMS, legacyQueueCallBackNumberEnabled = $legacyQueueCallbackNumber, pickupLogicMethod = $pickupLogicMethod, pickupLogicHoursBeforeOpen = $pickupLogicHoursBeforeOpen, pickupLogicHoursAfterOpen = $pickupLogicHoursAfterOpen, holidayPlayback = $holidayPlayback where pharmacy_number = $pharmacyNumber;";
					//echo $query_sql4;
					$result4 = mysql_query($query_sql4, $symagoRx) or die (mysql_error());	
					if(!$result4)
						{
						echo "The pharmacy update failed!";
						}
					else
						{
			  			echo "The pharmacy has been successfully updated!";
						}
					}
			  ?>
              </p>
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
mysql_free_result($rsPharmacy);
?>
