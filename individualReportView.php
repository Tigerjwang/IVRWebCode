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

$currentPage = $_SERVER["PHP_SELF"];

$searchEnd_rsIndividualCalls = "1";
if (isset($searchEndDate)) {
  $searchEnd_rsIndividualCalls = $searchEndDate;
}
$startSearch_rsIndividualCalls = "-1";
if (isset($searchStartDate)) {
  $startSearch_rsIndividualCalls = $searchStartDate;
}
$storeID_rsIndividualCalls = "-1";
if (isset($searchPharmacy)) {
  $storeID_rsIndividualCalls = $searchPharmacy;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsIndividualCalls = sprintf("SELECT RIGHT(ani,4) as callerID, call_duration as totalSeconds, adp_113 as refillRequests, adp_116 as statusRequests, adp_165 as transferRequests, adp_114 as hoursRequests FROM symagorx_adp_stats WHERE startdatetime >= %s AND startdatetime <= %s AND store_id LIKE %s", GetSQLValueString($startSearch_rsIndividualCalls, "text"),GetSQLValueString($searchEnd_rsIndividualCalls, "text"),GetSQLValueString($storeID_rsIndividualCalls, "text"));
$rsIndividualCalls = mysql_query($query_rsIndividualCalls, $symagoRx) or die(mysql_error());
$row_rsIndividualCalls = mysql_fetch_assoc($rsIndividualCalls);
$totalRows_rsIndividualCalls = mysql_num_rows($rsIndividualCalls);

$pharmacy_rsPharmacyInfo = "1";
if (isset($pharmacy)) {
  $pharmacy_rsPharmacyInfo = $pharmacy;
}
mysql_select_db($database_symagoRx, $symagoRx);
$query_rsPharmacyInfo = sprintf("SELECT pharmacy_name FROM symagorx_dnis WHERE pharmacy_ncpdpid = %s", GetSQLValueString($pharmacy_rsPharmacyInfo, "text"));
$rsPharmacyInfo = mysql_query($query_rsPharmacyInfo, $symagoRx) or die(mysql_error());
$row_rsPharmacyInfo = mysql_fetch_assoc($rsPharmacyInfo);
$totalRows_rsPharmacyInfo = mysql_num_rows($rsPharmacyInfo);

$queryString_rsIndividualCalls = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_rsIndividualCalls") == false && 
        stristr($param, "totalRows_rsIndividualCalls") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_rsIndividualCalls = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_rsIndividualCalls = sprintf("&totalRows_rsIndividualCalls=%d%s", $totalRows_rsIndividualCalls, $queryString_rsIndividualCalls);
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
  	$filename = "individualReport_".$reportNameStartDate."_".$reportNameEndDate."__gen_" . date('mdY') . ".xls";

  	header("Content-Disposition: attachment; filename=\"$filename\"");
  	header("Content-Type: application/vnd.ms-excel");
  
	echo "Caller ID"."\t"."Total Seconds"."\t"."Refill Request"."\t"."Status Request"."\t"."Transfer Request"."\t"."Hours Request". "\r\n";
	do {
		$data1 = $row_rsIndividualCalls['callerID'];
		$data2 = $row_rsIndividualCalls['totalSeconds'];
		if($row_rsIndividualCalls['refillRequests'] == 0)
		{
			$data3='No';
		}
		else
		{
			$data3='Yes';
		}
		if($row_rsIndividualCalls['statusRequests'] == 0)
		{
			$data4='No';
		}
		else
		{
			$data4='Yes';
		}
		if($row_rsIndividualCalls['transferRequests'] == 0)
		{
			$data5='No';
		}
		else
		{
			$data5='Yes';
		}
		if($row_rsIndividualCalls['hoursRequests'] ==0)
		{
			$data6 = 'No';
		}
		else
		{
			$data6= 'Yes';
		}
		$dataArray = array($data1, $data2, $data3, $data4, $data5, $data6);
		array_walk($dataArray, 'cleanData');
  		echo implode("\t", $dataArray) . "\r\n";
       } while ($row_rsIndividualCalls = mysql_fetch_assoc($rsIndividualCalls));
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
			<h1 class="title">individual report</h1>
			<div class="entry">
			  <p>Report that displays all calls individually.</p>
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
                <th>Caller ID <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></th>
                <th>Seconds <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></th>
                <th>Refill Requests <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></th>
                <th>Status Requests <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /></th>
                <th>End In Transfer <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" /></th>
                <th>Hours/Location Requests <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger6" /></th>
              </tr>
              <?php do { ?>
                <tr align="center">
                  <td><?php echo $row_rsIndividualCalls['callerID']; ?></td>
                  <td><?php echo $row_rsIndividualCalls['totalSeconds']; ?></td>
                  <td><?php 
				  if($row_rsIndividualCalls['refillRequests']==0)
				  {
					echo "No";
				  }
				  else
				  {
					echo "Yes";  
				  } ?></td>
                  <td><?php 
				  if($row_rsIndividualCalls['statusRequests']==0)
				  {
					echo "No";
				  }
				  else
				  {
					echo "Yes";  
				  } ?></td>
                  <td><?php 
				  if($row_rsIndividualCalls['transferRequests']==0)
				  {
					echo "No";
				  }
				  else
				  {
					echo "Yes";  
				  } ?></td>
                  <td><?php 
				  if($row_rsIndividualCalls['hoursRequests']==0)
				  {
					echo "No";
				  }
				  else
				  {
					echo "Yes";  
				  } ?></td>
                </tr>
                <?php } while ($row_rsIndividualCalls = mysql_fetch_assoc($rsIndividualCalls)); ?>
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
<div class="tooltipContent" id="sprytooltip6">If the caller requested hours<br />or location information.</div>
<div class="tooltipContent" id="sprytooltip5">If the call ended in a transfer.</div>
<div class="tooltipContent" id="sprytooltip3">If the caller requested status check.</div>
<div class="tooltipContent" id="sprytooltip2">If the caller requested refill.</div>
<div class="tooltipContent" id="sprytooltip1">Number of Seconds caller was<br />
in the IVR.</div>
<div class="tooltipContent" id="sprytooltip4">The Caller ID of the caller.</div>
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
<script type="text/javascript">
var sprytooltip4 = new Spry.Widget.Tooltip("sprytooltip4", "#sprytrigger1");
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger2");
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger3");
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger4");
var sprytooltip5 = new Spry.Widget.Tooltip("sprytooltip5", "#sprytrigger5");
var sprytooltip6 = new Spry.Widget.Tooltip("sprytooltip6", "#sprytrigger6");
</script>
<?php } ?>
</body>
</html>
<?php
mysql_free_result($rsIndividualCalls);

mysql_free_result($rsPharmacyInfo);
?>
