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

$searchEnd_rsHourlyTotals = "1";
if (isset($searchEndDate)) {
  $searchEnd_rsHourlyTotals = $searchEndDate;
}
$startSearch_rsHourlyTotals = "-1";
if (isset($searchStartDate)) {
  $startSearch_rsHourlyTotals = $searchStartDate;
}
$storeID_rsHourlyTotals = "-1";
if (isset($searchPharmacy)) {
  $storeID_rsHourlyTotals = $searchPharmacy;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsHourlyTotals = sprintf("SELECT count(*) as totalCalls, 	 (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 0 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 0hour, 	 (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 1 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 1hour,  (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 2 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 2hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 3 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 3hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 4 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 4hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 5 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 5hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 6 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 6hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 7 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 7hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 8 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 8hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 9 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 9hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 10 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 10hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 11 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 11hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 12 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 12hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 13 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 13hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 14 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 14hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 15 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 15hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 16 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 16hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 17 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 17hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 18 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 18hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 19 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 19hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 20 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 20hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 21 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 21hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 22 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 22hour, (SELECT COUNT(*) FROM symagorx_adp_stats WHERE 24hour = 23 AND startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s) AS 23hour FROM symagorx_adp_stats WHERE startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s ", GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"),GetSQLValueString($startSearch_rsHourlyTotals, "text"),GetSQLValueString($searchEnd_rsHourlyTotals, "text"),GetSQLValueString($storeID_rsHourlyTotals, "text"));
$rsHourlyTotals = mysql_query($query_rsHourlyTotals, $symagoRx) or die(mysql_error());
$row_rsHourlyTotals = mysql_fetch_assoc($rsHourlyTotals);
$totalRows_rsHourlyTotals = mysql_num_rows($rsHourlyTotals);

$pharmacy_rsPharmacyInfo = "1";
if (isset($pharmacy)) {
  $pharmacy_rsPharmacyInfo = $pharmacy;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacyInfo = sprintf("SELECT pharmacy_name FROM symagorx_dnis WHERE pharmacy_ncpdpid = %s", GetSQLValueString($pharmacy_rsPharmacyInfo, "text"));
$rsPharmacyInfo = mysql_query($query_rsPharmacyInfo, $symagoRx) or die(mysql_error());
$row_rsPharmacyInfo = mysql_fetch_assoc($rsPharmacyInfo);
$totalRows_rsPharmacyInfo = mysql_num_rows($rsPharmacyInfo);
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
  	$filename = "hourlyReport__".$reportNameStartDate."_".$reportNameEndDate."__gen_" . date('mdY') . ".xls";

  	header("Content-Disposition: attachment; filename=\"$filename\"");
  	header("Content-Type: application/vnd.ms-excel");
  
	echo "time"."\t"."calls"."\t"."percentage". "\r\n";
	$a=0;
	do {
		if ($a < 10)
		{
			$data1 = "0".$a.":00:00 - 0".$a.":59:59";
		}
		else if ($a == 23)
			{
				$data1 =  "23:00:00 - 23:59:59";
			}
		else
		{
			$data1 = $a.":00:00 - ".$a.":59:59";
		}
		$hour = $a.'hour';
		$data2 = $data.$row_rsHourlyTotals[$hour];
		$data3 = number_format(100*($row_rsHourlyTotals[$hour] / $row_rsHourlyTotals['totalCalls']),2);
  		$dataArray = array($data1, $data2, $data3);
		array_walk($dataArray, 'cleanData');
  		echo implode("\t", $dataArray) . "\r\n";
		$a++;
       } while ($a <= 23);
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
<?php if ($reportType=='chart'){ ?>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<script src="SpryAssets/SpryTooltip.js" type="text/javascript"></script>
<script type="text/javascript">      
google.load("visualization", "1", {packages:["corechart"]});      
google.setOnLoadCallback(drawChart);      
function drawChart() {        var data = google.visualization.arrayToDataTable([
          ['Hour', 'Calls'],
		  ['00:00:00',  <?php echo $row_rsHourlyTotals['0hour'] ?>],
		  ['01:00:00',  <?php echo $row_rsHourlyTotals['1hour'] ?>],
		  ['02:00-00',  <?php echo $row_rsHourlyTotals['2hour'] ?>],          
		  ['03:00:00',  <?php echo $row_rsHourlyTotals['3hour'] ?>],
		  ['04:00:00',  <?php echo $row_rsHourlyTotals['4hour'] ?>],
		  ['05:00:00',  <?php echo $row_rsHourlyTotals['5hour'] ?>],
		  ['06:00:00',  <?php echo $row_rsHourlyTotals['6hour'] ?>],
		  ['07:00:00',  <?php echo $row_rsHourlyTotals['7hour'] ?>],
		  ['08:00:00',  <?php echo $row_rsHourlyTotals['8hour'] ?>],
		  ['09:00:00',  <?php echo $row_rsHourlyTotals['9hour'] ?>],
		  ['10:00:00',  <?php echo $row_rsHourlyTotals['10hour'] ?>],
		  ['11:00:00',  <?php echo $row_rsHourlyTotals['11hour'] ?>],
		  ['12:00:00',  <?php echo $row_rsHourlyTotals['12hour'] ?>],
		  ['13:00:00',  <?php echo $row_rsHourlyTotals['13hour'] ?>],
		  ['14:00:00',  <?php echo $row_rsHourlyTotals['14hour'] ?>],
		  ['15:00:00',  <?php echo $row_rsHourlyTotals['15hour'] ?>],
		  ['16:00:00',  <?php echo $row_rsHourlyTotals['16hour'] ?>],
		  ['17:00:00',  <?php echo $row_rsHourlyTotals['17hour'] ?>],
		  ['18:00:00',  <?php echo $row_rsHourlyTotals['18hour'] ?>],
		  ['19:00:00',  <?php echo $row_rsHourlyTotals['19hour'] ?>],
		  ['20:00:00',  <?php echo $row_rsHourlyTotals['20hour'] ?>],
		  ['21:00:00',  <?php echo $row_rsHourlyTotals['21hour'] ?>],
		  ['22:00:00',  <?php echo $row_rsHourlyTotals['22hour'] ?>],
		  ['23:00:00',  <?php echo $row_rsHourlyTotals['23hour'] ?>]
		  ]);        
       
// use this site to review google charts
//https://google-developers.appspot.com/chart/interactive/docs/gallery/barchart		  
var options = {          
	title: "",          
	vAxis: {title: 'Hour',  titleTextStyle: {color: 'red'}},
	chartArea:{top:20},
	height:1000,
	colors:['#39597F']      
	};        
	
var chart = new google.visualization.BarChart(document.getElementById('chart_div'));        chart.draw(data, options);      
}    
</script>
<?php } ?> 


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
			<h1 class="title">hourly report</h1>
			<div class="entry">
			  <p>Report of calls based on hour the call was received.</p>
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
       		  		<input type = "image" src="images/excel.png" alt="" width="14" height="14"/>
			</form></p>
            
              <div class="entry">
            <?php if ($reportType == 'grid') {?>
            
			  <table width="100%" border="0">
			    <tr>
			      <th align="center">Time <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></th>
			      <th align="center">Calls <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></th>
			      <th align="center">Percentage <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></th>
		        </tr>
			    <tr>
			      <td align="center">00:00:00 - 00:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['0hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['0hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">01:00:00 - 01:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['1hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['1hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">02:00:00 - 02:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['2hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['2hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">03:00:00 - 03:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['3hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['3hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">04:00:00 - 04:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['4hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['4hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">05:00:00 - 05:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['5hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['5hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">06:00:00 - 06:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['6hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['6hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">07:00:00 - 07:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['7hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['7hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">08:00:00 - 08:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['8hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['8hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">09:00:00 - 09:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['9hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['9hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">10:00:00 - 10:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['10hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['10hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">11:00:00 - 11:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['11hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['11hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">12:00:00 - 12:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['12hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['12hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">13:00:00 - 13:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['13hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['13hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">14:00:00 - 14:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['14hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['14hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">15:00:00 - 15:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['15hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['15hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">16:00:00 - 16:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['16hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['16hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">17:00:00 - 17:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['17hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['17hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">18:00:00 - 18:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['18hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['18hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">19:00:00 - 19:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['19hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['19hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">20:00:00 - 20:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['20hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['20hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">21:00:00 - 21:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['21hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['21hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">22:00:00 - 22:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['22hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['22hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">23:00:00 - 23:59:59</td>
			      <td align="center"><?php echo $row_rsHourlyTotals['23hour']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsHourlyTotals['23hour'] / $row_rsHourlyTotals['totalCalls']),2); ?>%</td>
		        </tr>
		      </table>
                            
			
            <?php 
			}
			if ($reportType == 'chart') 
			{ ?>
				<div id="chart_div" style="width: 100%; height: 100%;"></div> 
              
                <?php
			}
			?>
            
               
              
              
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
<div class="tooltipContent" id="sprytooltip3">One hour period of time.</div>
<div class="tooltipContent" id="sprytooltip2">Total calls that occured during <br />
the specified period of time.</div>
<div class="tooltipContent" id="sprytooltip1">The percentage of calls that occurred <br />during the specified period of time.</div>
<?php } ?>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<?php if ($reportType=='grid'){ ?>
<script type="text/javascript">
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger3");
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger2");
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger1");
</script>
<?php } ?>
</body>
</html>
<?php
mysql_free_result($rsHourlyTotals);

mysql_free_result($rsPharmacyInfo);
?>
