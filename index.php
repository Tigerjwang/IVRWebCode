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

$MM_restrictGoTo = "login.php";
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
$query_rsTotalCalls = "SELECT SUM(ADP_100) as totDayCalls, symagorx_adp_stats.dnis, symagoRx_dnis.pharmacy_name FROM symagorx_adp_stats LEFT JOIN symagoRx_dnis on symagorx_adp_stats.dnis = symagoRx_dnis.dnis_1 WHERE startdatetime >= CURDATE() GROUP BY dnis";
$rsTotalCalls = mysql_query($query_rsTotalCalls, $symagoRx) or die(mysql_error());
$row_rsTotalCalls = mysql_fetch_assoc($rsTotalCalls);
$totalRows_rsTotalCalls = mysql_num_rows($rsTotalCalls);

mysql_select_db($database_symagoRx, $symagoRx);
$query_statsRecordset = "SELECT count(ADP_100) as totalCalls, sum(ADP_165) as totalTransfers, max(load_percentage) as maxLoadPercentage, sum(adp_161 + adp_162 + adp_163 + adp_164) as totalRealTransfers FROM symagorx_adp_stats WHERE DATE(startdatetime) = CURDATE()";
$statsRecordset = mysql_query($query_statsRecordset, $symagoRx) or die(mysql_error());
$row_statsRecordset = mysql_fetch_assoc($statsRecordset);
$totalRows_statsRecordset = mysql_num_rows($statsRecordset);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsRefills = "SELECT DISTINCT DAYNAME(DATE_FORMAT(startdatetime, '%Y-%m-%d')) as newDate, count(*), sum(adp_138) as totalEpicRefills, startdatetime FROM symagorx_adp_stats WHERE startdatetime BETWEEN DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND CURDATE() GROUP BY newDate ORDER BY startdatetime ASC";
$rsRefills = mysql_query($query_rsRefills, $symagoRx) or die(mysql_error());
$row_rsRefills = mysql_fetch_assoc($rsRefills);
$totalRows_rsRefills = mysql_num_rows($rsRefills);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacies = "SELECT pharmacy_name FROM symagorx_dnis";
$rsPharmacies = mysql_query($query_rsPharmacies, $symagoRx) or die(mysql_error());
$row_rsPharmacies = mysql_fetch_assoc($rsPharmacies);
$totalRows_rsPharmacies = mysql_num_rows($rsPharmacies);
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

<script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
	  google.load('visualization', '1', {packages:['gauge']});
      google.setOnLoadCallback(drawStuff);
	  
		function drawStuff() {
        drawChart1();
		drawChart2();
		drawChart3();
		};	
	  
      function drawChart1() {
        var data = google.visualization.arrayToDataTable([
          ['Pharmacy', 'Calls'],
          <?php do { ?>
		  [<?php echo "'";
		  	if($row_rsTotalCalls['pharmacy_name'] == '')
				{
					echo "Unknown";	
				}
			else
				{
					echo $row_rsTotalCalls['pharmacy_name'];
				}
			echo "'"; ?>,  <?php echo $row_rsTotalCalls['totDayCalls']; ?>],
		  <?php } while ($row_rsTotalCalls = mysql_fetch_assoc($rsTotalCalls)); ?>
        ]);

        var options = {
          title: 'Todays Pharmacy Calls',
          is3D: true,
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
        chart.draw(data, options);


      }
	  
      function drawChart2() {
        var data = google.visualization.arrayToDataTable([
          ['Type', 'Requests'],
		  ['Transfers', <?php echo $row_statsRecordset['totalRealTransfers']; ?>],
		  ['Self-Help', <?php 
		  $selfHelp = $row_statsRecordset['totalCalls'] - $row_statsRecordset['totalRealTransfers']; 
		  echo $selfHelp;
		  ?>]
        ]);

        var options = {
          title: 'Todays Call Transfers'

        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart'));
        chart.draw(data, options);
	  }
	  
	  function drawChart3() {
        var data = google.visualization.arrayToDataTable([
          ['Day', 'EPIC'],
		  
		  <?php do { ?>
		  [<?php echo "'".$row_rsRefills['newDate']."'"; ?>,  <?php echo $row_rsRefills['totalEpicRefills']; ?>],
		  <?php } while ($row_rsRefills = mysql_fetch_assoc($rsRefills)); ?> 
        ]);

        var options = {
          title: 'SymRx IVR Refills History',
          hAxis: {title: 'Day of Week',  titleTextStyle: {color: '#333'}},
          vAxis: {minValue: 0}
        };

        var chart = new google.visualization.AreaChart(document.getElementById('chart_div3'));
        chart.draw(data, options);
      }

	  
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
			<h1 class="title"><span class= "upper">SymRx</span> ivr dashboard  </h1>
			<div class="entry">
				<p>Provides a quick glance at how the SymRx IVR is doing.</p>
			</div>
			
		</div>
        
        
        
		<div class="post">
			<h2 class="title">Todays Call Transfers</h2>
			<div class="entry">
				<div id="piechart" style="width: 100%; height: 100%;"></div>
                </p>
			</div>
            
        
        <div class="post">
		  <h2 class="title">7 Day Refill History</h2>
			<div class="entry">
			  <div id="chart_div3" style="width: 96%; height: 100%;"></div>

              </p>
			</div>
			
		</div>
        
        <div class="post">
			<h2 class="title">Todays Pharmacy Calls</h2>
			<div class="entry">
			  <div id="piechart_3d" style="width: 100%; height: 100%;"></div>

                </p>
			</div>
			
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
mysql_free_result($rsTotalCalls);

mysql_free_result($statsRecordset);

mysql_free_result($rsRefills);

mysql_free_result($rsPharmacies);
?>
