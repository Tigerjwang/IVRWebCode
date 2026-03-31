<?php require_once('Connections/symagoRx.php'); ?>
<?php require_once('logAttempt.php'); ?>

<?php 
$emailAddress = $_POST['emailAddress']; 
$webUsername = $_POST['webUsername'];

$currentDate = date('m-d-Y H:i:s');
$compName = $_SERVER['REMOTE_ADDR'];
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
  
</div>
<!-- end header -->
<!-- start page -->
<div id="page">
	<!-- start content -->
	<div id="content">
		<div class="post">
			<h1 class="title">password	reset</h1>
			<div class="entry">
				<?php
					if (filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) 
					{
    					if($webUsername != '')
						{
							mysql_select_db($database_symagoRx, $symagoRx);
							$query_sql = "SELECT web_username, user_email FROM symagorx_users;";
							$result = mysql_query($query_sql, $symagoRx) or die (mysql_error());
							if(!$result)
							{
								echo "Nothing";
							}
							else
							{
							while($row = mysql_fetch_array($result)) 
							{
  								if($row['web_username'] == $webUsername)
									{
										if($row['user_email'] == $emailAddress)
										{
											$tempPassword = chr( mt_rand( 97 ,122 ) ) .substr( md5( time( ) ) ,1 );
											//echo $tempPassword;
											$query_sql4 = "UPDATE symagorx_users SET web_password = SHA1('$tempPassword'), user_status = 'Temp', owner = 'systemReset' WHERE web_username = '$webUsername' AND user_email = '$emailAddress';";
											//echo $query_sql4;
											$result4 = mysql_query($query_sql4, $symagoRx) or die (mysql_error());	
											if(!$result4)
											{
												echo "The password reset failed!";
											}
											else
											{
			  									echo "The password has been successfully reset!  Please check your email for your new temporary password";
												//send email
			  									$mailMessage = "Symago SymRx Account Activity Detected.\r\n\r\n";
			  									$mailMessage = $mailMessage.
			  				 					"User : System Reset"."\r\n".
							 					"Action : Password Changed"."\r\n".
							 					"Date & Time : ".$currentDate."\r\n".
							 					"Computer IP : ".$compName."\r\n"."\r\n".
												"Temp Password : ".$tempPassword."\r\n";
			  									$mailDisclaimer = "\r\n\r\n\r\n\r\n\r\n\r\n\r\nThis email and any files transmitted with it are confidential and intended solely for the use of the individual or entity to whom they are addressed. If you have received this email in error, please notify the system manager. This message contains confidential information and is intended only for the individual named. If you are not the named addressee, you should not disseminate, distribute or copy this email. Please notify the sender immediately by email if you have received this email by mistake and delete this email from your system. If you are not the intended recipient, you are notified that disclosing, copying, distributing or taking any action in reliance on the contents of this information is strictly prohibited.";
			  									$mailMessage = $mailMessage.$mailDisclaimer;
			  									$mailSubject = "Symago SymRx User Account Activity Report";
			  									$mailTo = $emailAddress; 
												$mailHeaders = "From: support@symago.com"; 
			  									mail($mailTo, $mailSubject, $mailMessage, $mailHeaders);
											}
										}
									}
							}
							}
						}
						else
						{
							echo "Invalid";
							exit();
						}
					}
					else
					{
							echo "Invalid";
							exit();		
					}
				?>
                
			</div>
			<div class="meta">
				
			</div>
		</div>
		
	</div>
	<!-- end content -->
	<!-- start sidebar -->
  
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
