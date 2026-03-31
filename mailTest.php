<?php
 $to = "support@symago.com";
 $subject = "PHP Email Configuration Test Email";
 $txt = "Test Email.  Please ignore this email, it is used to test the PHP configuration of a SymRx installation.";
 $headers = "From: support@symago.com" . "\r\n";

 mail($to,$subject,$txt,$headers);
 ?> 