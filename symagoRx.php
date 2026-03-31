<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_symagoRx = "db-aladdin";
$database_symagoRx = "SymagoRxMcLeod_db";
$username_symagoRx = "SymagoRxMcLeod";
$password_symagoRx = "SymRXMcLeod@030626";
$symagoRx = mysql_pconnect($hostname_symagoRx, $username_symagoRx, $password_symagoRx) or trigger_error(mysql_error(),E_USER_ERROR);
?>