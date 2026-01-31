<?php
$host='127.0.0.1'; $db='db_sarana'; $user='root'; $pass='';
$mysqli = new mysqli($host,$user,$pass,$db);
if($mysqli->connect_error){echo 'connect error: '.$mysqli->connect_error.PHP_EOL; exit(1);} 
$res = $mysqli->query("SELECT id,name,password FROM users");
if(!$res){ echo 'query error: '.$mysqli->error.PHP_EOL; exit(1);} 
while($row=$res->fetch_assoc()){ print_r($row); }
$mysqli->close();
