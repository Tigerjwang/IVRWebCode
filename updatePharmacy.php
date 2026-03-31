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
$pharmacyNumber = $_GET['pharmacyNumber']; 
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
if (isset($_GET['pharmacyNumber'])) {
  $colname_rsPharmacy = $_GET['pharmacyNumber'];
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
<link href="SpryAssets/SpryTooltip.css" rel="stylesheet" type="text/css" />
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryTooltip.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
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
			<h1 class="title"><?php echo $row_rsPharmacy['pharmacy_name']; ?></h1>
			<div class="entry">
			  <p>You can update the parameters for the pharmacy below.</p>
			</div>
			<div class="meta">
			  <form id="form1" method="post" action="changePharmacy.php">
			    <table width="80%" border="0" align="center">
			      <tr>
			        <th width="50%" align="right" scope="row">Pharmacy:</th>
			        <td><?php echo $row_rsPharmacy['pharmacy_name']; ?> <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger1" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Pharmacy NCPDPID:</th>
			        <td><label for="pharmacyNCPDPID"></label>
			          <span id="sprytextfield1">
                      <input name="pharmacyNCPDPID" type="text" id="pharmacyNCPDPID" value="<?php echo $row_rsPharmacy['pharmacy_ncpdpId']; ?>" size="10" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMinCharsMsg">5-10 Digits.</span><span class="textfieldMaxCharsMsg">5-10 Digits.</span><span class="textfieldInvalidFormatMsg">Numbers Only.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger2" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Pharmacy Rx Prefix:</th>
			        <td><label for="pharmacyPrefix"></label>
		            <input name="pharmacyPrefix" type="text" disabled="disabled" id="pharmacyPrefix" value="<?php echo $row_rsPharmacy['pharmacy_prefix']; ?>" size="3" />  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger3" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Pharmacy Name Message Number:</th>
			        <td><label for="pharmacyMsgNumber"></label>
			          <span id="sprytextfield2">
                      <input name="pharmacyMsgNumber" type="text" id="pharmacyMsgNumber" value="<?php echo $row_rsPharmacy['pharmacy_name_msg']; ?>" size="4" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMinCharsMsg">4 Digits.</span><span class="textfieldMaxCharsMsg">4 Digits.</span><span class="textfieldInvalidFormatMsg">Numbers Only.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger4" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Pharmacy Hours Message Number:</th>
			        <td><span id="sprytextfield3">
                    <input name="pharmacyHoursMsgNumber" type="text" id="pharmacyHoursMsgNumber" value="<?php echo $row_rsPharmacy['pharmacy_hours_msg']; ?>" size="4" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Numbers Only.</span><span class="textfieldMinCharsMsg">4 Digits.</span><span class="textfieldMaxCharsMsg">4 Digits.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger5" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">DNIS 1:</th>
			        <td><label for="pharmacyDNIS1"></label>
			          <span id="sprytextfield4">
                      <input name="pharmacyDNIS1" type="text" id="pharmacyDNIS1" value="<?php echo $row_rsPharmacy['dnis_1']; ?>" size="10" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Numbers Only.</span><span class="textfieldMinCharsMsg">1-11 Digits.</span><span class="textfieldMaxCharsMsg">1-11 Digits.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger6" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">DNIS 2:</th>
			        <td><label for="pharmacyDNIS2"></label>
			          <span id="sprytextfield5">
			          <input name="pharmacyDNIS2" type="text" id="pharmacyDNIS2" value="<?php echo $row_rsPharmacy['dnis_2']; ?>" size="10" />
		            <span class="textfieldInvalidFormatMsg">Digits Only.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger7" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Holiday Playback:</th>
			        <td><label for="select4"></label>
			          <select name="holidayPlayback" id="holidayPlayback">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['holidayPlayback']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['holidayPlayback']))) {echo "selected=\"selected\"";} ?>>No</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger37" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Multiple Languages:</th>
			        <td><label for="multipleLanguages"></label>
			          <select name="multipleLanguages" id="multipleLanguages">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['multipleLanguages']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['multipleLanguages']))) {echo "selected=\"selected\"";} ?>>No</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger30" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Delivery Option:</th>
			        <td><label for="PharmacyDeliveryOption"></label>
			          <select disabled name="PharmacyDeliveryOption" id="PharmacyDeliveryOption">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['delivery_option']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['delivery_option']))) {echo "selected=\"selected\"";} ?>>No</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger8" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Pharmacy Hours/Location Menu Option:</th>
			        <td><label for="pharmacyHoursOption"></label>
			          <span id="sprytextfield6">
                      <input name="pharmacyHoursOption" type="text" id="pharmacyHoursOption" value="<?php echo $row_rsPharmacy['pharmacy_hours_location_menu_option']; ?>" size="4" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Digits Only.</span><span class="textfieldMinCharsMsg">2 Digits.</span><span class="textfieldMaxCharsMsg">2 Digits.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger17" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Too Soon Percentage:</th>
			        <td><label for="tooSoonPercentage"></label>
			          <select name="tooSoonPercentage" id="tooSoonPercentage">
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>0</option>
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>1</option>
<option value="2" <?php if (!(strcmp(2, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>2</option>
			            <option value="3" <?php if (!(strcmp(3, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>3</option>
			            <option value="4" <?php if (!(strcmp(4, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>4</option>
			            <option value="5" <?php if (!(strcmp(5, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>5</option>
			            <option value="6" <?php if (!(strcmp(6, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>6</option>
			            <option value="7" <?php if (!(strcmp(7, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>7</option>
			            <option value="8" <?php if (!(strcmp(8, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>8</option>
			            <option value="9" <?php if (!(strcmp(9, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>9</option>
			            <option value="10" <?php if (!(strcmp(10, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>10</option>
			            <option value="11" <?php if (!(strcmp(11, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>11</option>
			            <option value="12" <?php if (!(strcmp(12, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>12</option>
			            <option value="13" <?php if (!(strcmp(13, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>13</option>
			            <option value="14" <?php if (!(strcmp(14, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>14</option>
			            <option value="15" <?php if (!(strcmp(15, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>15</option>
			            <option value="16" <?php if (!(strcmp(16, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>16</option>
			            <option value="17" <?php if (!(strcmp(17, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>17</option>
			            <option value="18" <?php if (!(strcmp(18, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>18</option>
			            <option value="19" <?php if (!(strcmp(19, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>19</option>
<option value="20" <?php if (!(strcmp(20, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>20</option>
<option value="21" <?php if (!(strcmp(21, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>21</option>
<option value="22" <?php if (!(strcmp(22, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>22</option>
<option value="23" <?php if (!(strcmp(23, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>23</option>
<option value="24" <?php if (!(strcmp(24, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>24</option>
<option value="25" <?php if (!(strcmp(25, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>25</option>
<option value="26" <?php if (!(strcmp(26, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>26</option>
<option value="27" <?php if (!(strcmp(27, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>27</option>
<option value="28" <?php if (!(strcmp(28, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>28</option>
<option value="29" <?php if (!(strcmp(29, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>29</option>
<option value="30" <?php if (!(strcmp(30, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>30</option>
<option value="31" <?php if (!(strcmp(31, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>31</option>
<option value="32" <?php if (!(strcmp(32, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>32</option>
<option value="33" <?php if (!(strcmp(33, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>33</option>
<option value="34" <?php if (!(strcmp(34, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>34</option>
<option value="35" <?php if (!(strcmp(35, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>35</option>
<option value="36" <?php if (!(strcmp(36, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>36</option>
<option value="37" <?php if (!(strcmp(37, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>37</option>
<option value="38" <?php if (!(strcmp(38, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>38</option>
<option value="39" <?php if (!(strcmp(39, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>39</option>
<option value="40" <?php if (!(strcmp(40, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>40</option>
<option value="41" <?php if (!(strcmp(41, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>41</option>
<option value="42" <?php if (!(strcmp(42, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>42</option>
<option value="43" <?php if (!(strcmp(43, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>43</option>
<option value="44" <?php if (!(strcmp(44, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>44</option>
<option value="45" <?php if (!(strcmp(45, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>45</option>
<option value="46" <?php if (!(strcmp(46, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>46</option>
<option value="47" <?php if (!(strcmp(47, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>47</option>
<option value="48" <?php if (!(strcmp(48, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>48</option>
<option value="49" <?php if (!(strcmp(49, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>49</option>
<option value="50" <?php if (!(strcmp(50, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>50</option>
<option value="51" <?php if (!(strcmp(51, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>51</option>
<option value="52" <?php if (!(strcmp(52, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>52</option>
<option value="53" <?php if (!(strcmp(53, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>53</option>
<option value="54" <?php if (!(strcmp(54, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>54</option>
<option value="55" <?php if (!(strcmp(55, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>55</option>
<option value="56" <?php if (!(strcmp(56, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>56</option>
<option value="57" <?php if (!(strcmp(57, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>57</option>
<option value="58" <?php if (!(strcmp(58, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>58</option>
<option value="59" <?php if (!(strcmp(59, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>59</option>
<option value="60" <?php if (!(strcmp(60, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>60</option>
<option value="61" <?php if (!(strcmp(61, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>61</option>
<option value="62" <?php if (!(strcmp(62, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>62</option>
<option value="63" <?php if (!(strcmp(63, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>63</option>
<option value="64" <?php if (!(strcmp(64, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>64</option>
<option value="65" <?php if (!(strcmp(65, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>65</option>
<option value="66" <?php if (!(strcmp(66, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>66</option>
<option value="67" <?php if (!(strcmp(67, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>67</option>
<option value="68" <?php if (!(strcmp(68, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>68</option>
<option value="69" <?php if (!(strcmp(69, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>69</option>
<option value="70" <?php if (!(strcmp(70, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>70</option>
<option value="71" <?php if (!(strcmp(71, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>71</option>
<option value="72" <?php if (!(strcmp(72, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>72</option>
<option value="73" <?php if (!(strcmp(73, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>73</option>
<option value="74" <?php if (!(strcmp(74, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>74</option>
<option value="75" <?php if (!(strcmp(75, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>75</option>
<option value="76" <?php if (!(strcmp(76, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>76</option>
<option value="77" <?php if (!(strcmp(77, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>77</option>
<option value="78" <?php if (!(strcmp(78, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>78</option>
<option value="79" <?php if (!(strcmp(79, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>79</option>
<option value="80" <?php if (!(strcmp(80, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>80</option>
<option value="81" <?php if (!(strcmp(81, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>81</option>
<option value="82" <?php if (!(strcmp(82, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>82</option>
<option value="83" <?php if (!(strcmp(83, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>83</option>
<option value="84" <?php if (!(strcmp(84, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>84</option>
<option value="85" <?php if (!(strcmp(85, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>85</option>
<option value="86" <?php if (!(strcmp(86, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>86</option>
<option value="87" <?php if (!(strcmp(87, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>87</option>
<option value="88" <?php if (!(strcmp(88, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>88</option>
<option value="89" <?php if (!(strcmp(89, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>89</option>
<option value="90" <?php if (!(strcmp(90, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>90</option>
<option value="91" <?php if (!(strcmp(91, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>91</option>
<option value="92" <?php if (!(strcmp(92, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>92</option>
<option value="93" <?php if (!(strcmp(93, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>93</option>
<option value="94" <?php if (!(strcmp(94, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>94</option>
<option value="95" <?php if (!(strcmp(95, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>95</option>
<option value="96" <?php if (!(strcmp(96, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>96</option>
<option value="97" <?php if (!(strcmp(97, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>97</option>
<option value="98" <?php if (!(strcmp(98, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>98</option>
<option value="99" <?php if (!(strcmp(99, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>99</option>
			            <option value="100" <?php if (!(strcmp(100, $row_rsPharmacy['RxTooSoonPercentage']))) {echo "selected=\"selected\"";} ?>>100</option>
                        
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger18" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Playback Refill Rx Number:</th>
			        <td><label for="refillRxPlayback"></label>
			          <select name="refillRxPlayback" id="refillRxPlayback">
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['refillRxPlayback']))) {echo "selected=\"selected\"";} ?>>No</option>
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['refillRxPlayback']))) {echo "selected=\"selected\"";} ?>>Yes</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger19" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Playback Status Rx Number:</th>
			        <td><label for="statusRxPlayback"></label>
			          <select name="statusRxPlayback" id="statusRxPlayback">
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['statusRxPlayback']))) {echo "selected=\"selected\"";} ?>>No</option>
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['statusRxPlayback']))) {echo "selected=\"selected\"";} ?>>Yes</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger20" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Use Last Name Verification:</th>
			        <td><label for="lastNameVerification"></label>
			          <select name="lastNameVerification" id="lastNameVerification">
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['lastNameVerification']))) {echo "selected=\"selected\"";} ?>>No</option>
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['lastNameVerification']))) {echo "selected=\"selected\"";} ?>>Yes</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger21" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Send Expired Rx to PMS:</th>
			        <td><label for="sendExpiredToPMS"></label>
			          <select name="sendExpiredToPMS" id="sendExpiredToPMS">
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['sendExpiredToPMS']))) {echo "selected=\"selected\"";} ?>>No</option>
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['sendExpiredToPMS']))) {echo "selected=\"selected\"";} ?>>Yes</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger22" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Send No Refills Remaining to PMS:</th>
			        <td><label for="sendNoRefillsToPMS"></label>
			          <select name="sendNoRefillsToPMS" id="sendNoRefillsToPMS">
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['sendNoRefillsToPMS']))) {echo "selected=\"selected\"";} ?>>No</option>
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['sendNoRefillsToPMS']))) {echo "selected=\"selected\"";} ?>>Yes</option>
                    </select>  <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger23" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Send C2 Drugs to PMS:</th>
			        <td><select name="sendC2DrugsToPMS" id="sendC2DrugsToPMS">
			          <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['sendC2DrugsToPMS']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			          <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['sendC2DrugsToPMS']))) {echo "selected=\"selected\"";} ?>>No</option>
		            </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger31" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Use Refill MRN Validation:</th>
			        <td><label for="refillMRNValidation"></label>
			          <select name="refillMRNValidation" id="refillMRNValidation">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['refillMRNValidation']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['refillMRNValidation']))) {echo "selected=\"selected\"";} ?>>No</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger24" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Playback Refill MRN Number:</th>
			        <td><label for="refillMRNPlayback"></label>
			          <select name="refillMRNPlayback" id="refillMRNPlayback">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['refillMRNPlayback']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['refillMRNPlayback']))) {echo "selected=\"selected\"";} ?>>No</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger25" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Use Status MRN Validation:</th>
			        <td><label for="statusMRNValidation"></label>
			          <select name="statusMRNValidation" id="statusMRNValidation">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['statusMRNValidation']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['statusMRNValidation']))) {echo "selected=\"selected\"";} ?>>No</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger26" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Playback Status MRN Number:</th>
			        <td><label for="statusMRNPlayback"></label>
			          <select name="statusMRNPlayback" id="statusMRNPlayback">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['statusMRNPlayback']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['statusMRNPlayback']))) {echo "selected=\"selected\"";} ?>>No</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger27" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">MRN Number Min Length:</th>
			        <td><label for="MRNminLength"></label>
			          <select name="MRNminLength" id="MRNminLength">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>1</option>
			            <option value="2" <?php if (!(strcmp(2, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>2</option>
			            <option value="3" <?php if (!(strcmp(3, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>3</option>
			            <option value="4" <?php if (!(strcmp(4, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>4</option>
			            <option value="5" <?php if (!(strcmp(5, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>5</option>
			            <option value="6" <?php if (!(strcmp(6, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>6</option>
			            <option value="7" <?php if (!(strcmp(7, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>7</option>
			            <option value="8" <?php if (!(strcmp(8, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>8</option>
			            <option value="9" <?php if (!(strcmp(9, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>9</option>
			            <option value="10" <?php if (!(strcmp(10, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>10</option>
			            <option value="11" <?php if (!(strcmp(11, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>11</option>
			            <option value="12" <?php if (!(strcmp(12, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>12</option>
			            <option value="13" <?php if (!(strcmp(13, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>13</option>
			            <option value="14" <?php if (!(strcmp(14, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>14</option>
			            <option value="15" <?php if (!(strcmp(15, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>15</option>
			            <option value="16" <?php if (!(strcmp(16, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>16</option>
			            <option value="17" <?php if (!(strcmp(17, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>17</option>
			            <option value="18" <?php if (!(strcmp(18, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>18</option>
			            <option value="19" <?php if (!(strcmp(19, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>19</option>
			            <option value="20" <?php if (!(strcmp(20, $row_rsPharmacy['MRNminLength']))) {echo "selected=\"selected\"";} ?>>20</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger28" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">MRN Number Max Length:</th>
			        <td><label for="MRNmaxLength"></label>
			          <select name="MRNmaxLength" id="MRNmaxLength">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>1</option>
			            <option value="2" <?php if (!(strcmp(2, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>2</option>
			            <option value="3" <?php if (!(strcmp(3, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>3</option>
			            <option value="4" <?php if (!(strcmp(4, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>4</option>
			            <option value="5" <?php if (!(strcmp(5, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>5</option>
			            <option value="6" <?php if (!(strcmp(6, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>6</option>
			            <option value="7" <?php if (!(strcmp(7, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>7</option>
			            <option value="8" <?php if (!(strcmp(8, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>8</option>
			            <option value="9" <?php if (!(strcmp(9, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>9</option>
			            <option value="10" <?php if (!(strcmp(10, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>10</option>
			            <option value="11" <?php if (!(strcmp(11, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>11</option>
			            <option value="12" <?php if (!(strcmp(12, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>12</option>
			            <option value="13" <?php if (!(strcmp(13, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>13</option>
			            <option value="14" <?php if (!(strcmp(14, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>14</option>
			            <option value="15" <?php if (!(strcmp(15, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>15</option>
			            <option value="16" <?php if (!(strcmp(16, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>16</option>
			            <option value="17" <?php if (!(strcmp(17, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>17</option>
			            <option value="18" <?php if (!(strcmp(18, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>18</option>
			            <option value="19" <?php if (!(strcmp(19, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>19</option>
			            <option value="20" <?php if (!(strcmp(20, $row_rsPharmacy['MRNmaxLength']))) {echo "selected=\"selected\"";} ?>>20</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger29" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Use Legacy Queue:</th>
			        <td><label for="legacyQueueEnabled"></label>
			          <select name="legacyQueueEnabled" id="legacyQueueEnabled">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['legacyQueueEnabled']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['legacyQueueEnabled']))) {echo "selected=\"selected\"";} ?>>No</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger32" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Use Legacy Queue Callback Number:</th>
			        <td><label for="legacyQueueCallbackNumber"></label>
			          <select name="legacyQueueCallbackNumber" id="legacyQueueCallbackNumber">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['legacyQueueCallBackNumberEnabled']))) {echo "selected=\"selected\"";} ?>>Yes</option>
			            <option value="0" <?php if (!(strcmp(0, $row_rsPharmacy['legacyQueueCallBackNumberEnabled']))) {echo "selected=\"selected\"";} ?>>No</option>
                    </select>
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger33" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Pickup Logic Method:</th>
			        <td><label for="select"></label>
			          <select name="pickupLogicMethod" id="select">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['pickupLogicMethod']))) {echo "selected=\"selected\"";} ?>>Method 1</option>
			            <option value="2" <?php if (!(strcmp(2, $row_rsPharmacy['pickupLogicMethod']))) {echo "selected=\"selected\"";} ?>>Method 2</option>
	                  </select>
			          <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger34" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Pickup Logic Hours Before Open:</th>
			        <td><label for="select2"></label>
			          <select name="pickupLogicHoursBeforeOpen" id="select2">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>1</option>
			            <option value="2" <?php if (!(strcmp(2, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>2</option>
			            <option value="3" <?php if (!(strcmp(3, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>3</option>
			            <option value="4" <?php if (!(strcmp(4, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>4</option>
			            <option value="5" <?php if (!(strcmp(5, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>5</option>
			            <option value="6" <?php if (!(strcmp(6, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>6</option>
			            <option value="7" <?php if (!(strcmp(7, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>7</option>
			            <option value="8" <?php if (!(strcmp(8, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>8</option>
			            <option value="9" <?php if (!(strcmp(9, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>9</option>
			            <option value="10" <?php if (!(strcmp(10, $row_rsPharmacy['pickupLogicHoursBeforeOpen']))) {echo "selected=\"selected\"";} ?>>10</option>
	                  </select>
			          <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger35" /></td>
		          </tr>
			      <tr>
			        <th align="right" scope="row">Pickup Logic Hours After Open:</th>
			        <td><label for="select3"></label>
			          <select name="pickupLogicHoursAfterOpen" id="select3">
			            <option value="1" <?php if (!(strcmp(1, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>1</option>
			            <option value="2" <?php if (!(strcmp(2, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>2</option>
			            <option value="3" <?php if (!(strcmp(3, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>3</option>
			            <option value="4" <?php if (!(strcmp(4, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>4</option>
			            <option value="5" <?php if (!(strcmp(5, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>5</option>
			            <option value="6" <?php if (!(strcmp(6, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>6</option>
			            <option value="7" <?php if (!(strcmp(7, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>7</option>
			            <option value="8" <?php if (!(strcmp(8, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>8</option>
			            <option value="9" <?php if (!(strcmp(9, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>9</option>
			            <option value="10" <?php if (!(strcmp(10, $row_rsPharmacy['pickupLogicHoursAfterOpen']))) {echo "selected=\"selected\"";} ?>>10</option>
	                  </select>
			          <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger36" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Patient Transfer Number:</th>
			        <td><label for="pharmacyPatientNumber"></label>
			          <span id="sprytextfield7">
                      <input name="pharmacyPatientNumber" type="text" id="pharmacyPatientNumber" value="<?php echo $row_rsPharmacy['patient_transfer']; ?>" size="11" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Digits Only.</span><span class="textfieldMinCharsMsg">1-11 Digits.</span><span class="textfieldMaxCharsMsg">1-11 Digits.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger9" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Patient Transfer When Closed Number:</th>
			        <td><label for="pharmacyPatientNumberClosed"></label>
			          <span id="sprytextfield8">
                      <input name="pharmacyPatientNumberClosed" type="text" id="pharmacyPatientNumberClosed" value="<?php echo $row_rsPharmacy['patient_transfer_closed']; ?>" size="11" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldMinCharsMsg">1-11 Digits.</span><span class="textfieldMaxCharsMsg">1-11 Digits.</span><span class="textfieldInvalidFormatMsg">Digits Only.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger10" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Physician Transfer Number:</th>
			        <td><label for="pharmacyPhysicianNumber"></label>
			          <span id="sprytextfield9">
                      <input name="pharmacyPhysicianNumber" type="text" id="pharmacyPhysicianNumber" value="<?php echo $row_rsPharmacy['physician_transfer']; ?>" size="11" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Digits Only.</span><span class="textfieldMinCharsMsg">1-11 Digits.</span><span class="textfieldMaxCharsMsg">1-11 Digits.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger11" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Physician Transfer When Closed Number:</th>
			        <td><label for="pharmacyPhysicianNumberClosed"></label>
			          <span id="sprytextfield10">
                      <input name="pharmacyPhysicianNumberClosed" type="text" id="pharmacyPhysicianNumberClosed" value="<?php echo $row_rsPharmacy['physician_transfer_closed']; ?>" size="11" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Digits Only.</span><span class="textfieldMinCharsMsg">1-11 Digits.</span><span class="textfieldMaxCharsMsg">1-11 Digits.</span></span><img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger12" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Mail Order Transfer:</th>
			        <td><label for="pharmacyMailOrderNumber"></label>
		            <input name="pharmacyMailOrderNumber" type="text" disabled="disabled" id="pharmacyMailOrderNumber" value="<?php echo $row_rsPharmacy['mail_order_transfer']; ?>" size="11" />
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger13" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Mail Order When Closed Transfer:</th>
			        <td><label for="pharmacyMailOrderNumberClosed"></label>
		            <input name="pharmacyMailOrderNumberClosed" type="text" disabled="disabled" id="pharmacyMailOrderNumberClosed" value="<?php echo $row_rsPharmacy['mail_order_transfer_closed']; ?>" size="11" />
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger14" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Delivery Transfer Number:</th>
			        <td><label for="pharmacyDeliveryNumber"></label>
		            <input name="pharmacyDeliveryNumber" type="text" disabled="disabled" id="pharmacyDeliveryNumber" value="<?php echo $row_rsPharmacy['delivery_transfer']; ?>" size="11" />
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger15" /></td>
		          </tr>
			      <tr>
			        <th width="50%" align="right" scope="row">Delivery When Closed Transfer:</th>
			        <td><label for="pharmacyDeliveryNumberClosed"></label>
		            <input name="pharmacyDeliveryNumberClosed" type="text" disabled="disabled" id="pharmacyDeliveryNumberClosed" value="<?php echo $row_rsPharmacy['delivery_transfer_closed']; ?>" size="11" />
		            <img src="images/newInfo.jpg" alt="" width="15" height="15" id="sprytrigger16" /></td>
		          </tr>
		        </table>
                <input name="pharmacyNumber" type="hidden" value="<?php echo $row_rsPharmacy['pharmacy_number']; ?>" />
                
		      <br /><center><input name="" type="submit" value="Update Pharmacy" /></center></form>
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
<div class="tooltipContent" id="sprytooltip37">This toggles on/off the playback of <br />holiday information at the begining of a call <br />right before playing the language menu.</div>
<div class="tooltipContent" id="sprytooltip36">This is how many hours to add to the opening time <br />of a pharmacy if the caller calls in after the<br />pharmacy has opened.  Used for method 2.</div>
<div class="tooltipContent" id="sprytooltip35">This is how many hours to add to the opening time<br />of a pharmacy if the caller calls in before the <br />pharmacy opens. Used for Method 2.</div>
<div class="tooltipContent" id="sprytooltip34">This identifies which method to use to determine<br />
the pickup date and time to play to the <br />caller after they have submited their refill request.<br />The different methods are defined within the call flow.</div>
<div class="tooltipContent" id="sprytooltip33">This enables or disables asking the caller <br />to enter a callback number if the legacy queue <br />option is enabled.</div>
<div class="tooltipContent" id="sprytooltip32">If this is enabled no Rx entered by a caller<br />
will ever say 'not found'.  Rather it will <br />store any Rx not found into a manual <br />queue for a pharmacist to manually work.</div>
<div class="tooltipContent" id="sprytooltip31">This enables or disables sending C2 drugs <br />
to the PMS system.</div>
<div class="tooltipContent" id="sprytooltip30">This enables or disables the language selection menu<br />
at the begining of a call.</div>
<div class="tooltipContent" id="sprytooltip29">This is only used if MRN Validation is on.<br />This sets the maximum number of digits for a <br />valid MRN number.</div>
<div class="tooltipContent" id="sprytooltip28">This is only used if MRN Validation is on.<br />
This sets the minimum number of digits for a <br />valid MRN number.</div>
<div class="tooltipContent" id="sprytooltip27">This toggles on/off the playback of the MRN<br />
after the caller has entered it.  If this <br />is set to "No", then after the caller<br />enters their MRN # the system will not ask the <BR />caller if this is correct before continueing.</div>
<div class="tooltipContent" id="sprytooltip26">This toggles on/off the MRN validation, which<br />
requires the caller to also enter their MRN # <br />as a secondary form of validation along<br />with their Rx number for status check.</div>
<div class="tooltipContent" id="sprytooltip25">This toggles on/off the playback of the MRN<br />
after the caller has entered it.  If this <br />is set to "No", then after the caller<br />enters their MRN # the system will not ask the <BR />caller if this is correct before continueing.</div>
<div class="tooltipContent" id="sprytooltip24">This toggles on/off the MRN validation, which<br />
requires the caller to also enter their MRN # <br />as a secondary form of validation along<br />with their Rx number for refill request.</div>
<div class="tooltipContent" id="sprytooltip23">This toggles on/off the sending<br />
of the Rx to the PMS when the<br />Rx has no refills remaining.</div>
<div class="tooltipContent" id="sprytooltip22">This toggles on/off the sending<br />
of the Rx to the PMS when the<br />Rx is expired.</div>
<div class="tooltipContent" id="sprytooltip21">This toggles on/off the playback<br />
of the LAST name after the Rx is found<br />to verify that the Rx is correct.</div>
<div class="tooltipContent" id="sprytooltip20">This toggles on/off the playback<br />
of the Rx Number after the caller enters it<br />at the prescription status check menu.</div>
<div class="tooltipContent" id="sprytooltip19">This toggles on/off the playback<br />
of the Rx Number after the caller enters it<br />at the prescription refill menu.</div>
<div class="tooltipContent" id="sprytooltip18">This is used to determine if an Rx<br />
is too soon to refill.<br />0 disables the too soon logic.<br />100 requires that all supply is used<br />before allowing to refill.</div>
<div class="tooltipContent" id="sprytooltip17">Option Number used in menu for <br />caller to select to hear hours & <br />location information for the pharmacy.</div>
<div class="tooltipContent" id="sprytooltip16">Phone number the IVR should transfer<br />
a caller that identifies that <br />they are calling for a <br />delivery option after hours.</div>
<div class="tooltipContent" id="sprytooltip15">Phone number the IVR should transfer<br />
a caller that identifies that <br />they are calling for a <br />delivery option during business hours.</div>
<div class="tooltipContent" id="sprytooltip14">Phone number the IVR should transfer<br />
a caller that identifies that <br />they are calling for a <br />mail order after hours.</div>
<div class="tooltipContent" id="sprytooltip13">Phone number the IVR should transfer<br />
a caller that identifies that <br />they are calling for a <br />mail order during business hours.</div>
<div class="tooltipContent" id="sprytooltip12">Phone number the IVR should transfer<br />
a caller that identifies that <br />they are calling from a <br />physician's office after hours.</div>
<div class="tooltipContent" id="sprytooltip11">Phone number the IVR should transfer<br />
a caller that identifies that <br />they are calling from a <br />physician's office during business hours.</div>
<div class="tooltipContent" id="sprytooltip10">Phone number the IVR should transfer<br />a caller to after hours.</div>
<div class="tooltipContent" id="sprytooltip9">Phone number the IVR should transfer<br />
a caller to during business hours.</div>
<div class="tooltipContent" id="sprytooltip8">Identifies if the pharmacy <br />has the delivery option available.</div>
<div class="tooltipContent" id="sprytooltip7">The secondary telephone number <br />
the caller calls for the <br />IVR applicaiton.</div>
<div class="tooltipContent" id="sprytooltip6">The Telephone Number the <br />
caller calls for the IVR application.</div>
<div class="tooltipContent" id="sprytooltip5">4 digit message number <br />
assigned to Pharmacy that plays <br />the pharmacy hours.</div>
<div class="tooltipContent" id="sprytooltip4">4 digit message number <br />
assigned to Pharmacy that plays <br />the pharmacy name.</div>
<div class="tooltipContent" id="sprytooltip3">First Numbers of Prescription <br />
number used to identify Pharmacy <br />that owns the Rx.</div>
<div class="tooltipContent" id="sprytooltip2">Unique NCPDP ID of Pharmacy.</div>
<div class="tooltipContent" id="sprytooltip1">Name of Pharmacy.</div>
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
var sprytooltip8 = new Spry.Widget.Tooltip("sprytooltip8", "#sprytrigger8");
var sprytooltip9 = new Spry.Widget.Tooltip("sprytooltip9", "#sprytrigger9");
var sprytooltip10 = new Spry.Widget.Tooltip("sprytooltip10", "#sprytrigger10");
var sprytooltip11 = new Spry.Widget.Tooltip("sprytooltip11", "#sprytrigger11");
var sprytooltip12 = new Spry.Widget.Tooltip("sprytooltip12", "#sprytrigger12");
var sprytooltip13 = new Spry.Widget.Tooltip("sprytooltip13", "#sprytrigger13");
var sprytooltip14 = new Spry.Widget.Tooltip("sprytooltip14", "#sprytrigger14");
var sprytooltip15 = new Spry.Widget.Tooltip("sprytooltip15", "#sprytrigger15");
var sprytooltip16 = new Spry.Widget.Tooltip("sprytooltip16", "#sprytrigger16");
var sprytooltip17 = new Spry.Widget.Tooltip("sprytooltip17", "#sprytrigger17");
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "integer", {minChars:5, maxChars:10});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "integer", {minChars:4, maxChars:4});
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3", "integer", {minChars:4, maxChars:4});
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4", "integer", {minChars:1, maxChars:11});
var sprytextfield5 = new Spry.Widget.ValidationTextField("sprytextfield5", "integer", {isRequired:false});
var sprytextfield6 = new Spry.Widget.ValidationTextField("sprytextfield6", "none", {minChars:2, maxChars:2});
var sprytextfield7 = new Spry.Widget.ValidationTextField("sprytextfield7", "none", {minChars:1, maxChars:11, isRequired:false});
var sprytextfield8 = new Spry.Widget.ValidationTextField("sprytextfield8", "none", {minChars:1, maxChars:11, isRequired:false});
var sprytextfield9 = new Spry.Widget.ValidationTextField("sprytextfield9", "none", {minChars:1, maxChars:11, isRequired:false});
var sprytextfield10 = new Spry.Widget.ValidationTextField("sprytextfield10", "none", {minChars:1, maxChars:11, isRequired:false});
var sprytooltip18 = new Spry.Widget.Tooltip("sprytooltip18", "#sprytrigger18");
var sprytooltip19 = new Spry.Widget.Tooltip("sprytooltip19", "#sprytrigger19");
var sprytooltip20 = new Spry.Widget.Tooltip("sprytooltip20", "#sprytrigger20");
var sprytooltip21 = new Spry.Widget.Tooltip("sprytooltip21", "#sprytrigger21");
var sprytooltip22 = new Spry.Widget.Tooltip("sprytooltip22", "#sprytrigger22");
var sprytooltip23 = new Spry.Widget.Tooltip("sprytooltip23", "#sprytrigger23");
var sprytooltip24 = new Spry.Widget.Tooltip("sprytooltip24", "#sprytrigger24");
var sprytooltip25 = new Spry.Widget.Tooltip("sprytooltip25", "#sprytrigger25");
var sprytooltip26 = new Spry.Widget.Tooltip("sprytooltip26", "#sprytrigger26");
var sprytooltip27 = new Spry.Widget.Tooltip("sprytooltip27", "#sprytrigger27");
var sprytooltip28 = new Spry.Widget.Tooltip("sprytooltip28", "#sprytrigger28");
var sprytooltip29 = new Spry.Widget.Tooltip("sprytooltip29", "#sprytrigger29");
var sprytooltip30 = new Spry.Widget.Tooltip("sprytooltip30", "#sprytrigger30");
var sprytooltip31 = new Spry.Widget.Tooltip("sprytooltip31", "#sprytrigger31");
var sprytooltip32 = new Spry.Widget.Tooltip("sprytooltip32", "#sprytrigger32");
var sprytooltip33 = new Spry.Widget.Tooltip("sprytooltip33", "#sprytrigger33");
var sprytooltip34 = new Spry.Widget.Tooltip("sprytooltip34", "#sprytrigger34");
var sprytooltip35 = new Spry.Widget.Tooltip("sprytooltip35", "#sprytrigger35");
var sprytooltip36 = new Spry.Widget.Tooltip("sprytooltip36", "#sprytrigger36");
var sprytooltip37 = new Spry.Widget.Tooltip("sprytooltip37", "#sprytrigger37");
</script>
</body>
</html>
<?php
mysql_free_result($rsPharmacy);
?>
