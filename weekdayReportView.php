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
  	$filename = "weekdayReport_".$reportNameStartDate."_".$reportNameEndDate."__gen_" . date('mdY') . ".xls";

  	header("Content-Disposition: attachment; filename=\"$filename\"");
  	header("Content-Type: application/vnd.ms-excel");
  
	echo "weekday"."\t"."calls"."\t"."percentage". "\r\n";
	$a=0;
	do {
		$dayArray = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
		$dayAbrArray = array('0', '1', '2', '3', '4', '5', '6');
		$data1 = $dayArray[$a];
		$day = $dayAbrArray[$a].'day';
		$data2 = $row_rsWeekdayTotals[$day];
		$data3 = number_format(100*($row_rsWeekdayTotals[$day] / $row_rsWeekdayTotals['totalCalls']),2);
  		$dataArray = array($data1, $data2, $data3);
		array_walk($dataArray, 'cleanData');
  		echo implode("\t", $dataArray) . "\r\n";
		$a++;
       } while ($a <= 6);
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
          ['Weekday', 'Calls'],
		  ['Monday',  <?php echo $row_rsWeekdayTotals['0day'] ?>],
		  ['Tuesday',  <?php echo $row_rsWeekdayTotals['1day'] ?>],
		  ['Wednesday',  <?php echo $row_rsWeekdayTotals['2day'] ?>],          
		  ['Thursday',  <?php echo $row_rsWeekdayTotals['3day'] ?>],
		  ['Friday',  <?php echo $row_rsWeekdayTotals['4day'] ?>],
		  ['Saturday',  <?php echo $row_rsWeekdayTotals['5day'] ?>],
		  ['Sunday',  <?php echo $row_rsWeekdayTotals['6day'] ?>]
		  ]);        
       
// use this site to review google charts
//https://google-developers.appspot.com/chart/interactive/docs/gallery/barchart		  
var options = {          
	title: "",          
	vAxis: {title: 'Day',  titleTextStyle: {color: 'red'}},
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
			<h1 class="title">weekday report</h1>
			<div class="entry">
			  <p>Report of calls based on the day the call was received.</p>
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
			      <th align="center">Day <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></th>
			      <th align="center">Calls <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></th>
			      <th align="center">Percentage <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></th>
		        </tr>
			    <tr>
			      <td align="center">Monday</td>
			      <td align="center"><?php echo $row_rsWeekdayTotals['0day']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsWeekdayTotals['0day'] / $row_rsWeekdayTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">Tuesday</td>
			      <td align="center"><?php echo $row_rsWeekdayTotals['1day']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsWeekdayTotals['1day'] / $row_rsWeekdayTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">Wednesday</td>
			      <td align="center"><?php echo $row_rsWeekdayTotals['2day']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsWeekdayTotals['2day'] / $row_rsWeekdayTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">Thursday</td>
			      <td align="center"><?php echo $row_rsWeekdayTotals['3day']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsWeekdayTotals['3day'] / $row_rsWeekdayTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">Friday</td>
			      <td align="center"><?php echo $row_rsWeekdayTotals['4day']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsWeekdayTotals['4day'] / $row_rsWeekdayTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">Saturday</td>
			      <td align="center"><?php echo $row_rsWeekdayTotals['5day']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsWeekdayTotals['5day'] / $row_rsWeekdayTotals['totalCalls']),2); ?>%</td>
		        </tr>
			    <tr>
			      <td align="center">Sunday</td>
			      <td align="center"><?php echo $row_rsWeekdayTotals['6day']; ?></td>
			      <td align="center"><?php echo number_format(100*($row_rsWeekdayTotals['6day'] / $row_rsWeekdayTotals['totalCalls']),2); ?>%</td>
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
<div class="tooltipContent" id="sprytooltip3">Day of the week.</div>
<div class="tooltipContent" id="sprytooltip2">Total calls that occured during <br />
the specified weekday.</div>
<div class="tooltipContent" id="sprytooltip1">The percentage of calls that occurred <br />during the specified weekday.</div>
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
mysql_free_result($rsWeekdayTotals);

mysql_free_result($rsPharmacyInfo);
?>
