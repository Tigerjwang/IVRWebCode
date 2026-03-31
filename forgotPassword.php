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
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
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
			<h1 class="title">forgot your password?</h1>
			<div class="entry">
				<p>Please fill in your username and we will  send you an email with your new temporary password.</p>
			</div>
			<div class="meta">
			  <form id="form1" method="post" action="sendPassword.php">
			    <table width="100%" border="0">
			      <tr>
			        <th width="40%" align="right" scope="row">Email Address:</th>
			        <td><label for="emailAddress"></label>
			          <span id="sprytextfield1">
                      <input name="emailAddress" type="text" id="emailAddress" size="50" />
                    <span class="textfieldRequiredMsg">Required.</span><span class="textfieldInvalidFormatMsg">Invalid Format.</span></span></td>
		          </tr>
			      <tr>
			        <th width="40%" align="right" scope="row">Username:</th>
			        <td><label for="webUsername"></label>
			          <span id="sprytextfield2">
			          <input type="text" name="webUsername" id="webUsername" />
		            <span class="textfieldRequiredMsg">Required.</span></span></td>
		          </tr>
		        </table>
			    <p>&nbsp;</p>
			    <p>
			      <center><input type="submit" name="button" id="button" value="Submit" /></center>
			    </p>
		      </form>
				
			</div>
		</div>
		
	</div>
	<!-- end content -->
	<!-- start sidebar --><!-- end sidebar -->
  <div style="clear: both;">&nbsp;</div>
</div>
<!-- end page -->
<!-- start footer -->
<div id="footer">
  <p id="legal">Copyright © <?php echo date(Y); ?> Symago, LLC <br />All Rights Reserved. 
Use of this web site constitutes acceptance of the <a href="http://www.symago.com/">Symago LLC</a> Terms of Use policy..</p>
</div>
<!-- end footer -->
<script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "email");
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2");
</script>
</body>
</html>
