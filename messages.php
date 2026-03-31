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
$query_rsMessages = "SELECT symagorx_special_messages.pharmacy_number,symagorx_special_messages.msg_2001,symagorx_special_messages.msg_2002, symagorx_special_messages.msg_2003, symagorx_special_messages.msg_2004, symagorx_special_messages.msg_2005, symagorx_dnis.pharmacy_name FROM symagorx_special_messages LEFT JOIN symagorx_dnis ON symagorx_special_messages.pharmacy_number = symagorx_dnis.pharmacy_number ORDER BY symagorx_dnis.pharmacy_number ASC;";
$rsMessages = mysql_query($query_rsMessages, $symagoRx) or die(mysql_error());
$row_rsMessages = mysql_fetch_assoc($rsMessages);
$totalRows_rsMessages = mysql_num_rows($rsMessages);

mysql_select_db($database_symagoRx, $symagoRx);
$query_rsGlobalMessages = "SELECT msg_2006 FROM symagorx_special_messages ORDER BY pharmacy_number LIMIT 1;";
$rsGlobalMessages = mysql_query($query_rsGlobalMessages, $symagoRx) or die(mysql_error());
$row_rsGlobalMessages = mysql_fetch_assoc($rsGlobalMessages);
$totalRows_rsGlobalMessages = mysql_num_rows($rsGlobalMessages);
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
<link href="SpryAssets/SpryTooltip.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryTooltip.js" type="text/javascript"></script>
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
			<h1 class="title">special messages</h1>
			<div class="entry">
			  <p>Below is the status of the 5 special messages for each defined Pharmacy. You can click on the Pharmacy name toggle each special message.</p>
			</div>
			<div class="meta">
              <table width="100%" border="0">
                <tr>
                  <th>Pharmacy <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></th>
                  <th>msg 2001 <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></th>
                  <th>msg 2002 <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></th>
                  <th>msg 2003 <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /></th>
                  <th>msg 2004 <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" /></th>
                  <th>msg 2005 <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger6" /></th>
                  
                </tr>
                <?php do { ?>
                  <tr>
                    <td align="center"><a href="updateMessages.php?pharmacyNumber=<?php echo $row_rsMessages['pharmacy_number']; ?>"><?php echo $row_rsMessages['pharmacy_name']; ?></a></td>
                    <td align="center"><?php if ($row_rsMessages['msg_2001'] == 1)
					{
						echo 'on';
					}
					else
					{
						echo 'off';	
					}?></td>
                    <td align="center"><?php if ($row_rsMessages['msg_2002'] == 1)
					{
						echo 'on';
					}
					else
					{
						echo 'off';	
					}?></td>
                    <td align="center"><?php if ($row_rsMessages['msg_2003'] == 1)
					{
						echo 'on';
					}
					else
					{
						echo 'off';	
					}?></td>
                    <td align="center"><?php if ($row_rsMessages['msg_2004'] == 1)
					{
						echo 'on';
					}
					else
					{
						echo 'off';	
					}?></td>
                    <td align="center"><?php if ($row_rsMessages['msg_2005'] == 1)
					{
						echo 'on';
					}
					else
					{
						echo 'off';	
					}?></td>
                    
                  </tr>
                  <?php } while ($row_rsMessages = mysql_fetch_assoc($rsMessages)); ?>
              </table>
            </div>
            <div class="meta">
              <table width="100%" border="0">
                <tr>
                  <th>Pharmacy <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></th>
                  <th>msg 2006 <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger7" /></th>
                  </tr>
                <tr>
                  <td align="center"><a href="updateGlobalMessages.php">All Pharmacies</a></td>
                  <td align="center"><?php if ($row_rsGlobalMessages['msg_2006'] == 1)
					{
						echo 'on';
					}
					else
					{
						echo 'off';	
					}?></td>
                </tr>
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
<div class="tooltipContent" id="sprytooltip7">Status of GLOBAL Special Message 2006.</div>
<div class="tooltipContent" id="sprytooltip6">Status of Special Message 2005.</div>
<div class="tooltipContent" id="sprytooltip5">Status of Special Message 2004.</div>
<div class="tooltipContent" id="sprytooltip4">Status of Special Message 2003.</div>
<div class="tooltipContent" id="sprytooltip3">Status of Special Message 2002.</div>
<div class="tooltipContent" id="sprytooltip2">Status of Special Message 2001.</div>
<div class="tooltipContent" id="sprytooltip1">Name of the Pharmacy.</div>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<script type="text/javascript">
var sprytooltip1 = new Spry.Widget.Tooltip("sprytooltip1", "#sprytrigger1");
var sprytooltip2 = new Spry.Widget.Tooltip("sprytooltip2", "#sprytrigger2");
var sprytooltip3 = new Spry.Widget.Tooltip("sprytooltip3", "#sprytrigger3");
var sprytooltip4 = new Spry.Widget.Tooltip("sprytooltip4", "#sprytrigger4");
var sprytooltip5 = new Spry.Widget.Tooltip("sprytooltip5", "#sprytrigger5");
var sprytooltip6 = new Spry.Widget.Tooltip("sprytooltip6", "#sprytrigger6");
var sprytooltip7 = new Spry.Widget.Tooltip("sprytooltip7", "#sprytrigger7");
</script>
</body>
</html>
<?php
mysql_free_result($rsMessages);

mysql_free_result($rsGlobalMessages);
?>
