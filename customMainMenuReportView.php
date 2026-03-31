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
	$startYear = $_POST['startYear'];
	$startMonth = $_POST['startMonth'];
	$startDay = $_POST['startDay'];
	$endYear = $_POST['endYear'];
	$endMonth = $_POST['endMonth'];
	$endDay = $_POST['endDay'];
	$reportType = $_POST['reportType'];
	$displayStartDate = $startMonth . "/" . $startDay . "/" . $startYear;
	$displayEndDate = $endMonth . "/" . $endDay . "/" . $endYear;
	$searchStartDate = $startYear . "-" . $startMonth . "-" . $startDay." 00:00:00";
	$searchEndDate = $endYear . "-" . $endMonth . "-" . $endDay." 23:59:59";
	$reportNameStartDate = $startMonth.$startDay.$startYear;
	$reportNameEndDate = $endMonth.$endDay.$endYear;
	$pharmacy = $_POST['pharmacy'];
	$pharmacyNCPDPID = $_POST['pharmacyNCPDPID'];
	if($pharmacy == 'ALL')
		{
			$searchPharmacy = '%';
		}
		else
		{
			$searchPharmacy = $pharmacyNCPDPID;
		}
			
			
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

$searchEndDate_rsPharmacyData = "0";
if (isset($searchEndDate)) {
  $searchEndDate_rsPharmacyData = $searchEndDate;
}
$searchStartDate_rsPharmacyData = "-1";
if (isset($searchStartDate)) {
  $searchStartDate_rsPharmacyData = $searchStartDate;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacyData = sprintf("SELECT DISTINCT symagorx_adp_stats.store_id as pharmacyNCPDPID, count(*) as pharmacyCalls, sum(adp_165) as pharmacyTransfers, symagorx_dnis.pharmacy_name, symagorx_dnis.pharmacy_ncpdpid, sum(adp_161 + adp_162 + adp_163 + adp_164 + adp_165 + adp_166 + adp_167 + adp_168 + adp_169) as totalRealTransfers, sum(adp_113) as mainMenuRefills,  sum(adp_116) as mainMenuStatus,  sum(adp_118) as mainMenuPharmTransfer,  sum(adp_165) as mainMenuFinancialTransfer,  sum(adp_114) as mainMenuHours,  sum(adp_168) as mainMenuHospitalTransfer  FROM symagorx_adp_stats LEFT JOIN symagorx_dnis ON symagorx_adp_stats.store_id = symagorx_dnis.pharmacy_ncpdpid WHERE startdatetime >= %s AND startdatetime <= %s GROUP BY pharmacyNCPDPID ORDER BY pharmacyNCPDPID", GetSQLValueString($searchStartDate_rsPharmacyData, "text"),GetSQLValueString($searchEndDate_rsPharmacyData, "text"));
$rsPharmacyData = mysql_query($query_rsPharmacyData, $symagoRx) or die(mysql_error());
$row_rsPharmacyData = mysql_fetch_assoc($rsPharmacyData);
$totalRows_rsPharmacyData = mysql_num_rows($rsPharmacyData);
?>
<?php 
if ($reportType == 'excel')
{
	function cleanData(&$str)
  	{
    $str = preg_replace("/\t/", "\\t", $str);
    $str = preg_replace("/\r?\n/", "\\n", $str);
    if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"';
  	}

  	// filename for download
  	$filename = "customMainMenuReport_".$reportNameStartDate."_".$reportNameEndDate."__gen_" . date('mdY') . ".xls";

  	header("Content-Disposition: attachment; filename=\"$filename\"");
  	header("Content-Type: application/vnd.ms-excel");
  
	echo "pharmacy"."\t"."calls"."\t"."refill"."\t"."status"."\t"."transfers"."\t"."hours". "\r\n";
	do {
		if($row_rsPharmacyData['pharmacy_name'] == '')
		{
			$data1= "Unknown";	
		}
		else
		{
			$data1 = $row_rsPharmacyData['pharmacy_name'];
		}
		$data2 = $row_rsPharmacyData['pharmacyCalls'];
		$data3 = $row_rsPharmacyData['mainMenuRefills'];
		$data4 = $row_rsPharmacyData['mainMenuStatus'];
		$data5 = $row_rsPharmacyData['mainMenuPharmTransfer'];
		$data6 = $row_rsPharmacyData['mainMenuHours'];
  		$dataArray = array($data1, $data2, $data3, $data4, $data5, $data6);
		array_walk($dataArray, 'cleanData');
  		echo implode("\t", $dataArray) . "\r\n";
       } while ($row_rsPharmacyData = mysql_fetch_assoc($rsPharmacyData));
exit;	   
}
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
			<h1 class="title">main menu custom report</h1>
			<div class="entry">
				<p>Custom main menu report for the SymRx IVR.</p>
			</div>
			
		</div>
		<div class="post">
        <h2 class="title"><?php echo $pharmacy.'   '.$displayStartDate ?> - <?php echo $displayEndDate ?></h2>
        <form action="" method="post" target="_self">
               		<a href="javascript:window.print();"><img src="images/printIcon.png" alt="print" width="14" height="14" /></a> |
               		<input type ="hidden" name="reportType" value="excel" />
                    <input type ="hidden" name="startMonth" value="<?php echo $startMonth; ?>" />
                    <input type ="hidden" name="startDay" value="<?php echo $startDay; ?>" />                
                    <input type ="hidden" name="startYear" value="<?php echo $startYear; ?>" />                
                    <input type ="hidden" name="endYear" value="<?php echo $endYear; ?>" />                
                    <input type ="hidden" name="endMonth" value="<?php echo $endMonth; ?>" />                
                    <input type ="hidden" name="endDay" value="<?php echo $endDay; ?>" />
                    <input type ="hidden" name="pharmacy" value="<?php echo $pharmacy; ?>" />
       		  		<input type = "image" src="images/excel.png" alt="" width="14" height="14"/>
			</form></p>
			
		  <div class="entry">
				
			  <p></p>
              <table width="100%" border="0">
                <tr>
                  <th>Pharmacy</th>
                  <th>Calls</th>
                  <th>Refill</th>
                  <th>Status</th>
                  <th>Pharmacy Transfer</th>
                  <th>Hours</th>
                </tr>
                <?php do { ?>
                  <tr>
                    <td align="center"><?php 
					if($row_rsPharmacyData['pharmacy_name'] == '')
					{
					echo "Unknown";	
					}
					else
					{
					echo $row_rsPharmacyData['pharmacy_name'];
					}
					?></td>
                    <td align="center"><?php echo $row_rsPharmacyData['pharmacyCalls']; ?></td>
                    <td align="center"><?php echo $row_rsPharmacyData['mainMenuRefills']; ?></td>
                    <td align="center"><?php echo $row_rsPharmacyData['mainMenuStatus']; ?></td>
                    <td align="center"><?php echo $row_rsPharmacyData['mainMenuPharmTransfer']; ?></td>
                    <td align="center"><?php echo $row_rsPharmacyData['mainMenuHours']; ?></td>
                  </tr>
                  <?php } while ($row_rsPharmacyData = mysql_fetch_assoc($rsPharmacyData)); ?>
              </table>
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
mysql_free_result($rsPharmacyData);

mysql_free_result($statsRecordset);
?>