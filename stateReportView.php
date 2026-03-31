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

$searchStartDate_rsStateCalls = "1";
if (isset($searchStartDate)) {
  $searchStartDate_rsStateCalls = $searchStartDate;
}
$searchEndDate_rsStateCalls = "2";
if (isset($searchEndDate)) {
  $searchEndDate_rsStateCalls = $searchEndDate;
}
$storeID_rsStateCalls = "3";
if (isset($searchPharmacy)) {
  $storeID_rsStateCalls = $searchPharmacy;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsStateCalls = sprintf(" SELECT DISTINCT call_state_abbr as state, count(*) as stateCalls, call_state as stateName FROM symagorx_adp_stats WHERE startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s GROUP BY state ORDER BY state", GetSQLValueString($searchStartDate_rsStateCalls, "text"),GetSQLValueString($searchEndDate_rsStateCalls, "text"),GetSQLValueString($storeID_rsStateCalls, "text"));
$rsStateCalls = mysql_query($query_rsStateCalls, $symagoRx) or die(mysql_error());
$row_rsStateCalls = mysql_fetch_assoc($rsStateCalls);
$totalRows_rsStateCalls = mysql_num_rows($rsStateCalls);

$searchStartDate_rsTotalCalls = "0";
if (isset($searchStartDate)) {
  $searchStartDate_rsTotalCalls = $searchStartDate;
}
$searchEndDate_rsTotalCalls = "1";
if (isset($searchEndDate)) {
  $searchEndDate_rsTotalCalls = $searchEndDate;
}
$pharmacyID_rsTotalCalls = "2";
if (isset($searchPharmacy)) {
  $pharmacyID_rsTotalCalls = $searchPharmacy;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsTotalCalls = sprintf("SELECT count(*) as totalCalls FROM symagorx_adp_stats WHERE startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s", GetSQLValueString($searchStartDate_rsTotalCalls, "text"),GetSQLValueString($searchEndDate_rsTotalCalls, "text"),GetSQLValueString($pharmacyID_rsTotalCalls, "text"));
$rsTotalCalls = mysql_query($query_rsTotalCalls, $symagoRx) or die(mysql_error());
$row_rsTotalCalls = mysql_fetch_assoc($rsTotalCalls);
$totalRows_rsTotalCalls = mysql_num_rows($rsTotalCalls);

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
  	$filename = "stateReport_".$reportNameStartDate."_".$reportNameEndDate."__gen_" . date('mdY') . ".xls";

  	header("Content-Disposition: attachment; filename=\"$filename\"");
  	header("Content-Type: application/vnd.ms-excel");
  
	echo "state"."\t"."calls"."\t"."percentage". "\r\n";
	do {
		$data1 = $row_rsStateCalls['state'];
		$data2 = $row_rsStateCalls['stateCalls'];
		$data3 = number_format(100*($row_rsStateCalls['stateCalls'] / $row_rsTotalCalls['totalCalls']),2);
  		$dataArray = array($data1, $data2, $data3);
		array_walk($dataArray, 'cleanData');
  		echo implode("\t", $dataArray) . "\r\n";
       } while ($row_rsStateCalls = mysql_fetch_assoc($rsStateCalls));
exit;	   
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link href="favicon.ico" rel="shortucut icon" />
<?php if ($reportType=='chart'){ ?>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<script type="text/javascript">      
google.load("visualization", "1", {packages:["corechart"]});      
google.setOnLoadCallback(drawChart);      
function drawChart() {        var data = google.visualization.arrayToDataTable([
          ['State', 'Calls'],
		  <?php do { ?>
		  [<?php echo "'".$row_rsStateCalls['state']."'"; ?>,  <?php echo $row_rsStateCalls['stateCalls']; ?>],
		  <?php } while ($row_rsStateCalls = mysql_fetch_assoc($rsStateCalls)); ?>
		  ]);        
       
// use this site to review google charts
//https://google-developers.appspot.com/chart/interactive/docs/gallery/barchart		  
var options = {          
	title: "",          
	vAxis: {title: 'States',  titleTextStyle: {color: 'red'}},
	chartArea:{top:20},
	height:1000,
	colors:['#39597F']      
	};        
	
var chart = new google.visualization.BarChart(document.getElementById('chart_div'));        chart.draw(data, options);      
}

 
</script>
<?php } ?> 

<?php if ($reportType=='map'){ ?>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>    
<script type="text/javascript">      
google.load("visualization", "1", {packages:['geochart']});      
google.setOnLoadCallback(drawMap);      
function drawMap() {
      var data = google.visualization.arrayToDataTable([
        ['State', 'Calls'],
        <?php do { ?>
		  [<?php echo "'".$row_rsStateCalls['stateName']."'"; ?>,  <?php echo $row_rsStateCalls['stateCalls']; ?>],
		  <?php } while ($row_rsStateCalls = mysql_fetch_assoc($rsStateCalls)); ?>
      ]);

      var options = {};
      options['region'] = 'US';
      options['displayMode'] = 'regions';
	  options['resolution'] = 'provinces';

      var container = document.getElementById('map_canvas');
      var chart = new google.visualization.GeoChart(container);
      chart.draw(data, options);
    };

 
</script>
<?php } ?>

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
			<h1 class="title">state report</h1>
			<div class="entry">
			  <p>Report that displays calls based on the state of the caller.</p>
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
            <center><table width="100%" border="0">
              <tr>
                <th align="center">State </th>
                <th align="center">Calls </th>
                <th align="center">Percentage </th>
              </tr>
              <?php do { ?>
                <tr>
                  <td align="center"><?php if($row_rsStateCalls['state'] == '')
				  							{
												echo '?';	
											}
											else
											{
												echo $row_rsStateCalls['state'];
											}?></td>
                  <td align="center"><?php echo $row_rsStateCalls['stateCalls']; ?></td>
                  <td align="center"><?php echo number_format(100*($row_rsStateCalls['stateCalls'] / $row_rsTotalCalls['totalCalls']),2); ?>%</td>
                </tr>
                <?php } while ($row_rsStateCalls = mysql_fetch_assoc($rsStateCalls)); ?>
            </table></center>
<?php 
			}
			if ($reportType == 'chart') 
			{ ?>
			  <div id="chart_div" style="width: 100%; height: 100%;"></div> 
              
                <?php
			}
			if ($reportType == 'map')
			{ ?>
				<div id='map_canvas'></div>	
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
mysql_free_result($rsStateCalls);

mysql_free_result($rsTotalCalls);

mysql_free_result($rsPharmacyInfo);
?>
