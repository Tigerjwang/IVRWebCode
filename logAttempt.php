<?php
//logging function to be used to log both successful and unsucessful 
//attempts to the webiste.

function logAttempt($user, $status, $ip, $host)
{
	//connecting to database
	include 'Connections/symagoRx.php';	
	
	//formating data to make sure nothing is larger than the db field size for each parameter
	$user = substr($user, 0, 19); //user field is defined as being 20 characters long in db
	$status = substr($status, 0, 19); //status field is defined as being 20 characters long in db
	$ip = substr($ip, 0, 79); //ip filed is defined as being 80 characters long in db
	$host = substr($host, 0, 99); //host field is defined as being 100 characters long in db
	
	//connecting to database
	mysql_select_db($database_symagoRx, $symagoRx);
	
	//checking if user account is locked
	$query_sqlLocked = "SELECT * FROM symagorx_users WHERE web_username = '$user';";
	$resultLocked = mysql_query($query_sqlLocked, $symagoRx) or die (mysql_error());
	while($rowLocked = mysql_fetch_object($resultLocked))
    {                                                                       
    	//getting values from db table
        $user_status=$rowLocked->user_status;
		if($user_status == 'Locked')
		{
			header("Location: ". "accountLocked.php" );
			exit();
		}
	}

	//creating query
	$query_sqlAttempt = "INSERT INTO symagorx_login_attempts SET web_username = '$user', attempt_status = '$status', host_ip = '$ip', host_name = '$host';";

	//executing query
	$resultAttempt = mysql_query($query_sqlAttempt, $symagoRx) or die (mysql_error());
	
	//checking if status sent to be logged was Failure
	//If yes, then will check to see if last 5 attempts for this user were also Failure
	//If yes, then will set the account status in the user table to be 'Locked'
	if($status == 'Failure')
	{
		$query_sqlFailure = "SELECT * FROM symagorx_login_attempts WHERE web_username = '$user' ORDER BY attempt_date DESC LIMIT 5;";
		$resultFailure = mysql_query($query_sqlFailure, $symagoRx) or die (mysql_error());
		$failureCount = 0;
		while($rowFailure = mysql_fetch_object($resultFailure))
       	{                                                                       
            //getting values from db table
            $attempt_status=$rowFailure->attempt_status;
			if($attempt_status == 'Failure')
			{
				$failureCount++;
			}
		}
		//If the last 5 attemts were failures for the same user account, then the account is updated as being locked.
		if($failureCount >= 5)
		{
			$query_sqlUpdate = "UPDATE symagorx_users SET user_status = 'Locked' WHERE web_username = '$user';";
			$resultUpdate = mysql_query($query_sqlUpdate, $symagoRx) or die (mysql_error());
			header("Location: ". "accountLocked.php" );
			exit();
		}
	}
	elseif($status=='Login')
	{
		$query_sqlTemp = "SELECT * FROM symagorx_users WHERE web_username = '$user';";
		$resultTemp = mysql_query($query_sqlTemp, $symagoRx) or die (mysql_error());
		while($rowTemp = mysql_fetch_object($resultTemp))
    	{                                                                       
    		//getting values from db table
        	$user_status=$rowTemp->user_status;
			if($user_status == 'Temp')  //This is here to check if account has been setup with a temp password
			{
				//to fully log out a visitor we need to clear the session varialbles
  				$_SESSION['MM_Username'] = NULL;
  				$_SESSION['MM_UserGroup'] = NULL;
  				$_SESSION['PrevUrl'] = NULL;
  				unset($_SESSION['MM_Username']);
  				unset($_SESSION['MM_UserGroup']);
  				unset($_SESSION['PrevUrl']);
				session_destroy();
				header("Location: ". "newPassword.php" );
				exit();
			}
			elseif($user_status == 'Expired')  //This is here to check if an account has been set to password expired
			{
				//to fully log out a visitor we need to clear the session varialbles
  				$_SESSION['MM_Username'] = NULL;
  				$_SESSION['MM_UserGroup'] = NULL;
  				$_SESSION['PrevUrl'] = NULL;
  				unset($_SESSION['MM_Username']);
  				unset($_SESSION['MM_UserGroup']);
  				unset($_SESSION['PrevUrl']);
				session_destroy();
				header("Location: ". "newPassword.php" );
				exit();
			}
			else
			{
				//do nothing
			}
		}
	
	}
	
	//closing db connection
	mysql_close($symagoRx);
	
}

			
?>