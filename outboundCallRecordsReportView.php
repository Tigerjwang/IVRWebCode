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
$listType = $_POST['listType'];
if($listType == 'ALL')
{
	$searchListType = '%';	
}
else
{
	$searchListType = $listType;
}
$pharmacy = $_POST['pharmacy'];
	if($pharmacy == 'ALL')
		{
			$searchPharmacy = '%';
		}
		else
		{
			$searchPharmacy = $pharmacy;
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

$searchEnd_rsWeekdayTotals = "1";
if (isset($searchEndDate)) {
  $searchEnd_rsWeekdayTotals = $searchEndDate;
}
$startSearch_rsWeekdayTotals = "-1";
if (isset($searchStartDate)) {
  $startSearch_rsWeekdayTotals = $searchStartDate;
}
$storeID_rsWeekdayTotals = "-1";
if (isset($searchPharmacy)) {
  $storeID_rsWeekdayTotals = $searchPharmacy;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsWeekdayTotals = sprintf("SELECT count(*) as totalCalls, 	 (SELECT COUNT(*) FROM symagorx_adp_stats WHERE WEEKDAY(creation_date) = 0 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 0day, 	 (SELECT COUNT(*) FROM symagorx_adp_stats WHERE WEEKDAY(creation_date) = 1 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 1day,   (SELECT COUNT(*) FROM symagorx_adp_stats WHERE WEEKDAY(creation_date) = 2 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 2day, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE WEEKDAY(creation_date) = 3 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 3day, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE WEEKDAY(creation_date) = 4 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 4day, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE WEEKDAY(creation_date) = 5 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 5day, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE WEEKDAY(creation_date) = 6 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 6day FROM symagorx_adp_stats WHERE startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s", GetSQLValueString($startSearch_rsWeekdayTotals, "text"),GetSQLValueString($searchEnd_rsWeekdayTotals, "text"),GetSQLValueString($storeID_rsWeekdayTotals, "text"),GetSQLValueString($startSearch_rsWeekdayTotals, "text"),GetSQLValueString($searchEnd_rsWeekdayTotals, "text"),GetSQLValueString($storeID_rsWeekdayTotals, "text"),GetSQLValueString($startSearch_rsWeekdayTotals, "text"),GetSQLValueString($searchEnd_rsWeekdayTotals, "text"),GetSQLValueString($storeID_rsWeekdayTotals, "text"),GetSQLValueString($startSearch_rsWeekdayTotals, "text"),GetSQLValueString($searchEnd_rsWeekdayTotals, "text"),GetSQLValueString($storeID_rsWeekdayTotals, "text"),GetSQLValueString($startSearch_rsWeekdayTotals, "text"),GetSQLValueString($searchEnd_rsWeekdayTotals, "text"),GetSQLValueString($storeID_rsWeekdayTotals, "text"),GetSQLValueString($startSearch_rsWeekdayTotals, "text"),GetSQLValueString($searchEnd_rsWeekdayTotals, "text"),GetSQLValueString($storeID_rsWeekdayTotals, "text"),GetSQLValueString($startSearch_rsWeekdayTotals, "text"),GetSQLValueString($searchEnd_rsWeekdayTotals, "text"),GetSQLValueString($storeID_rsWeekdayTotals, "text"),GetSQLValueString($startSearch_rsWeekdayTotals, "text"),GetSQLValueString($searchEnd_rsWeekdayTotals, "text"),GetSQLValueString($storeID_rsWeekdayTotals, "text"));
$rsWeekdayTotals = mysql_query($query_rsWeekdayTotals, $symagoRx) or die(mysql_error());
$row_rsWeekdayTotals = mysql_fetch_assoc($rsWeekdayTotals);
$totalRows_rsWeekdayTotals = mysql_num_rows($rsWeekdayTotals);

$pharmacy_rsPharmacyInfo = "1";
if (isset($pharmacy)) {
  $pharmacy_rsPharmacyInfo = $pharmacy;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacyInfo = sprintf("SELECT pharmacy_name FROM symagorx_dnis WHERE pharmacy_ncpdpid = %s", GetSQLValueString($pharmacy_rsPharmacyInfo, "text"));
$rsPharmacyInfo = mysql_query($query_rsPharmacyInfo, $symagoRx) or die(mysql_error());
$row_rsPharmacyInfo = mysql_fetch_assoc($rsPharmacyInfo);
$totalRows_rsPharmacyInfo = mysql_num_rows($rsPharmacyInfo);

$storeID_rsOutboundCallRecords = "1";
if (isset($searchPharmacy)) {
  $storeID_rsOutboundCallRecords = $searchPharmacy;
}
$searchEnd_rsOutboundCallRecords = "1";
if (isset($searchEndDate)) {
  $searchEnd_rsOutboundCallRecords = $searchEndDate;
}
$startSearch_rsOutboundCallRecords = "1";
if (isset($searchStartDate)) {
  $startSearch_rsOutboundCallRecords = $searchStartDate;
}
$listType_rsOutboundCallRecords = "0";
if (isset($searchListType)) {
  $listType_rsOutboundCallRecords = $searchListType;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsOutboundCallRecords = sprintf("SELECT RIGHT(symagorx_outdial_adp_stats.telephone_number,4) as phoneNumber, symagorx_outdial_adp_stats.list_type, symagorx_outdial_adp_stats.dnis, symagorx_outdial_adp_stats.store_id, symagorx_outdial_adp_stats.startdatetime, symagorx_outdial_adp_stats.adp_101, symagorx_outdial_adp_stats.adp_102, symagorx_outdial_adp_stats.adp_103, symagorx_outdial_adp_stats.adp_104, symagorx_outdial_adp_stats.adp_105, symagorx_outdial_adp_stats.adp_106, symagorx_outdial_adp_stats.adp_107, symagorx_outdial_adp_stats.adp_108, symagorx_outdial_adp_stats.adp_109, symagorx_outdial_adp_stats.adp_110, symagorx_outdial_adp_stats.adp_120, symagorx_dnis.pharmacy_name, symagorx_dnis.pharmacy_ncpdpid, symagorx_outdial_listtype.list_type, symagorx_outdial_listtype.list_common_name FROM symagorx_outdial_adp_stats LEFT JOIN symagoRx_dnis on symagorx_outdial_adp_stats.store_id = symagoRx_dnis.pharmacy_ncpdpid LEFT JOIN symagorx_outdial_listtype ON symagorx_outdial_adp_stats.list_type = symagorx_outdial_listtype.list_type WHERE symagorx_outdial_adp_stats.startdatetime >= %s AND symagorx_outdial_adp_stats.startdatetime <= %s AND symagorx_outdial_adp_stats.store_id LIKE %s AND symagorx_outdial_adp_stats.list_type LIKE %s GROUP BY startdatetime ORDER BY telephone_number, startdatetime ASC", GetSQLValueString($startSearch_rsOutboundCallRecords, "text"),GetSQLValueString($searchEnd_rsOutboundCallRecords, "text"),GetSQLValueString($storeID_rsOutboundCallRecords, "text"),GetSQLValueString($listType_rsOutboundCallRecords, "text"));
$rsOutboundCallRecords = mysql_query($query_rsOutboundCallRecords, $symagoRx) or die(mysql_error());
$row_rsOutboundCallRecords = mysql_fetch_assoc($rsOutboundCallRecords);
$totalRows_rsOutboundCallRecords = mysql_num_rows($rsOutboundCallRecords);
//echo $query_rsOutboundCallRecords;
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
  	$filename = "outboundCallRecordsReport_".$reportNameStartDate."_".$reportNameEndDate."__gen_" . date('mdY') . ".xls";

  	header("Content-Disposition: attachment; filename=\"$filename\"");
  	header("Content-Type: application/vnd.ms-excel");
  
	echo "phone number"."\t"."call attempt"."\t"."list type"."\t"."pharmacy"."\t"."call result". "\r\n";
	do {
		$data1 = 'XXX-XXX-'.$row_rsOutboundCallRecords['phoneNumber'];
		$data2 = $row_rsOutboundCallRecords['startdatetime'];
		$data3 = $row_rsOutboundCallRecords['list_common_name'];
		$data4 = $row_rsOutboundCallRecords['pharmacy_name'];
		
$callResult = '';

if($row_rsOutboundCallRecords['adp_101'] == '1')
{
	$callResult = 	"Answer";
}
if($row_rsOutboundCallRecords['adp_102'] == '1')
{
	$callResult = 	"Answering Machine";
}
if($row_rsOutboundCallRecords['adp_103'] == '1')
{
	$callResult = 	"Busy";
}
if($row_rsOutboundCallRecords['adp_104'] == '1')
{
	$callResult = 	"No Answer";
}
if($row_rsOutboundCallRecords['adp_105'] == '1')
{
	$callResult = 	"Error";
}
if($row_rsOutboundCallRecords['adp_108'] == '1')
{
	$callResult = 	"Picked Up";
}
if($row_rsOutboundCallRecords['adp_120'] == '1')
{
	$callResult = 	"Texted";
}	
	
		$data5 = $callResult;
  		$dataArray = array($data1, $data2, $data3, $data4, $data5);
		array_walk($dataArray, 'cleanData');
  		echo implode("\t", $dataArray) . "\r\n";
       } while ($row_rsOutboundCallRecords = mysql_fetch_assoc($rsOutboundCallRecords));
	   
exit;	   
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link href="favicon.ico" rel="shortucut icon" />
<link href="favicon.ico" rel="shortucut icon" />
<link href="SpryAssets/SpryTooltip.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryTooltip.js" type="text/javascript"></script>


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
			<h1 class="title">outbound call records report</h1>
			<div class="entry">
			  <p>Report that displays each outbound call.</p>
			</div>
			
		</div>
			<div class="post">
			<h2 class="title"><?php 
			if($row_rsPharmacyInfo['pharmacy_name'] == '')
			{
				echo "All Pharmacies";	
			}
			else
			{
				echo $row_rsPharmacyInfo['pharmacy_name'] ;
			}
			?> (<?php echo $displayStartDate. ' - ' .$displayEndDate ; ?>)</h2>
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
                    <input type ="hidden" name="listType" value="<?php echo $listType; ?>" />
       		  		<input type = "image" src="images/excel.png" alt="" width="14" height="14"/>
			</form></p>
            
              <div class="entry">
              <?php if ($reportType == 'grid') {?>
                <center>
                  <table width="100%" border="1">
                    <tr>
                      <th align="center">Phone Number</th>
                      <th align="center">Call Attempt</th>
                      <th align="center">List Type</th>
                      <th align="center">Pharmacy</th>
                      <th align="center">Call Result</th>
                      
                    </tr>

                    <?php do { 
					$callResult = '';

if($row_rsOutboundCallRecords['adp_101'] != '0')
{
	$callResult = 	"Answer";
}
if($row_rsOutboundCallRecords['adp_102'] != '0')
{
	$callResult = 	"Answering Machine";
}
if($row_rsOutboundCallRecords['adp_103'] != '0')
{
	$callResult = 	"Busy";
}
if($row_rsOutboundCallRecords['adp_104'] != '0')
{
	$callResult = 	"No Answer";
}
if($row_rsOutboundCallRecords['adp_105'] != '0')
{
	$callResult = 	"Error";
}
if($row_rsOutboundCallRecords['adp_108'] != '0')
{
	$callResult = 	"Picked Up";
}
if($row_rsOutboundCallRecords['adp_120'] != '0')
{
	$callResult = 	"Texted";
}				?>
                      <tr>
                        <td align="center"><?php echo 'XXX-XXX-'.$row_rsOutboundCallRecords['phoneNumber']; ?></td>
                        <td align="center"><?php echo $row_rsOutboundCallRecords['startdatetime']; ?></td>    
                        <td align="center"><?php echo $row_rsOutboundCallRecords['list_common_name']; ?></td>
                        <td align="center"><?php echo $row_rsOutboundCallRecords['pharmacy_name']; ?></td>
                        <td align="center"><?php echo $callResult; ?></td>
                        
                    </tr>
                      <?php } while ($row_rsOutboundCallRecords = mysql_fetch_assoc($rsOutboundCallRecords)); ?>
                  </table>
                </center>
                <?php 
			}
			if ($reportType == 'chart') 
			{ ?>
				<div id="chart_div" style="width: 100%; height: 100%;"></div> 
              
                <?php
			}
			?>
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
<?php if ($reportType=='grid'){ ?>

<?php } ?>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<?php if ($reportType=='grid'){ ?>

<?php } ?>
</body>
</html>
<?php
mysql_free_result($rsWeekdayTotals);

mysql_free_result($rsPharmacyInfo);

mysql_free_result($rsOutboundCallRecords);
?>
