<div id="sidebar">
		<ul>
        	<li>
            <h2><b>Welcome <?php echo $_SESSION['MM_Username'];  ?></b></h2>
            <ul>
					<li><a href="accountProfile.php">account profile</a></li>
			</ul>
            </li>
			<li>
				<h2><strong>administration</strong></h2>
				<ul>
                                 <li><a href="pharmacies.php">pharmacies</a></li>
				<li><a href="settings.php">settings</a></li>
					<li><a href="messages.php">special messages</a></li>
                    <li><a href="holidays.php">holidays</a></li>
                    <li><a href="hours.php">hours of operation</a></li>
                    <li><a href="accounts.php">accounts</a></li>
                    
				</ul>
			</li>
            
            <li>
			  <h2><strong>reports</strong></h2>
				<ul>
               <!-- <li><a href="legacyQueue.php">legacy queue</a></li>  -->

					<li><a href="callReports.php">call reports</a></li>
					
					<!--<li><a href="customReports.php">custom reports</a></li>-->
					<li><a href="symRxInfo.php">SymRx info</a></li>
					
				</ul>
            </li>
	  </ul>
  </div>