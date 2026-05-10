<?php

require 'arabicTools.class.php';
date_default_timezone_set('asia/riyadh');
  date('Y-m-d H:i:s');
  $date=date('Y-m-d');
  $time=date('H:i:s');
  $arabicToolsObj = new ArabicTools();
  $ar_date=$arabicToolsObj->arabicDate('hj:Y-m-d',time());

 date_default_timezone_set('asia/riyadh');
  $synch_timestamp=date('Y-m-d H:i:s');

?><?php
session_start();
require ("conn.php");

if(!isset($_SESSION['username'])){
?><meta http-equiv="refresh" content="0;url=index.php"><?php
      die();
}

$username=$_SESSION['username'];
$password=$_SESSION['password'];
$Branches=$_SESSION['Branches'];
$acount_type=$_SESSION['acount_type'];
$user_ID=$_SESSION['user_ID'];
$iqama_no=$_SESSION['iqama_no'] ?? '';
$email=$_SESSION['email'];
$name=$_SESSION['name'];
$updates=$_SESSION['updates'];

$ses_sql = mysqli_query($conn,"select * from user where username='$username' and Activation=1");
if ($ses_sql && mysqli_num_rows($ses_sql) > 0) {
  $row = mysqli_fetch_array($ses_sql,MYSQLI_ASSOC);
  $current_user = $row;
  $username =$row['username'];
  $password =$row['password'];
  $user_ID=$row['ID'];
  $email1=$row['email'];
  $acount_type=$row['acount_type'];
  $login_session = $row['username'];
} else {
  $current_user = [];
}

$query9 = "select * from col_table ";
$result9 = mysqli_query($conn,$query9);
while($result9 && $row9=mysqli_fetch_array($result9))
{
$col1=$row9['col1'];
$col2=$row9['col2'];
$col3=$row9['col3'];
$col4=$row9['col4'];
$col5=$row9['col5'];
$col6=$row9['col6'];
$col7=$row9['col7'];
$col8=$row9['col8'];
$col9=$row9['col9'];
$col10=$row9['col10'];

$col11=$row9['col11'];
$col12=$row9['col12'];
$col13=$row9['col13'];
$col14=$row9['col14'];
$col15=$row9['col15'];
$col16=$row9['col16'];
$col17=$row9['col17'];
$col18=$row9['col18'];
$col19=$row9['col19'];
$col20=$row9['col20'];

}
?>
<style>
@media print{


    #Header, #Footer { display: none !important; }
    .noprint {
        display: none;
    }

}
</style><link href="https://fonts.googleapis.com/css?family=Amiri|Katibeh|Lateef|Scheherazade" rel="stylesheet">
<link href='https://fonts.googleapis.com/css?family=Droid%20Arabic%20Kufi' rel='stylesheet' type='text/css'>
