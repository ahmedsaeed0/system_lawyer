<?php

require_once 'vendor/autoload.php';

use Salla\ZATCA\GenerateQrCode;
use Salla\ZATCA\Tags\InvoiceDate;
use Salla\ZATCA\Tags\InvoiceTaxAmount;
use Salla\ZATCA\Tags\InvoiceTotalAmount;
use Salla\ZATCA\Tags\Seller;
use Salla\ZATCA\Tags\TaxNumber;




?>

 

<?php
error_reporting(0);
 //include('session.php'); 
  //include('font2.php'); 


?>
<!DOCTYPE html>
<html>
<head>

  <style type=text/css>
 
 


.pagebreak {  page-break-before: always;
 }
</style>

<meta charset="UTF-8">
	 <?
 
 
include ("conn.php");
 
 ?>


<title>سند صرف رقم  <?php echo $_GET['ID']; ?></title><meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="favicon.ico"/>
<script type="text/javascript">
function framePrint(whichFrame){
parent[whichFrame].focus();
parent[whichFrame].print();
}
</script>

 
 

 
 
 
 



<style>
<!--
 p.MsoNormal
	{mso-style-parent:"";
	margin-bottom:.0001pt;
	text-align:right;
	direction:rtl;
	unicode-bidi:embed;
	font-size:16.0pt;
	font-family:"Times New Roman","serif";
	font-weight:bold; margin-left:0cm; margin-right:0cm; margin-top:0cm}
-->

 body {
  width: 100%;
 
  margin: 0;
  padding: 0;
}

.border {
  position: fixed;
  top: 0;
  left: 0;
  border: 3px solid #000;
  width: 100%;
  height: 100%;
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

 body {
  width: 100%;
 
  margin: 0;
  padding: 0;
}

 

</style>

	<style type="text/css">
 
	
@media screen {
  div.divFooter {
    display: none;
  }
}
@media print {
  div.divFooter {
    position: fixed;
    bottom: 0;
  }
}

 

	</style>
</head>
<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" style="text-align: center; background-attachment: fixed">
 

 
 <b><font size="5">
 

 
 <? for($x=1;$x<=1;$x++){ ?>    

 <?
 	    $ID= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['ID']), ENT_QUOTES, "utf-8")); 


$result=mysqli_query($conn,"select * from expenses   where ID='$ID'      ");
while($row=mysqli_fetch_array($result))
{
  $aqdID=$row['aqdID'];
  $aqdID=$row['aqdID'];
   $ID_user=$row['ID_user'];
?>

</font></b>

<div align="center">                      
  <table   border=0 width=100% dir="ltr"  >
 <tr>
 <td align="center">
	<b><font size="5">
	<img src="h2.jpg" width="100%"></font></b></td>
 
 </tr>
 </table>  

 
 
				<table border="0" width="100%" cellspacing="0" cellpadding="0" height="21">
					<tr>
							<td  >
						<table border="0" width="100%" style="border-collapse: collapse"  >
							 
							<tr>
								<td  width="27%" align="center" dir="rtl">
								<p class="MsoNormal" align="center" dir="RTL">
								<font size="5">
								<span style="font-family: Droid Arabic Kufi">
								  التاريخ : <?
 
echo  $row['exchange_date'];
 
 
 ?>  
								</span></font></td>
								<td  width="23%">&nbsp;</td>
								<td  width="49%" rowspan="2">
								<p dir="RTL" align="center" class="MsoNormal">
								<font size="5">
								<span style="font-family: Droid Arabic Kufi">#    
					 						  <?
 
echo  $pr=$row['exchange_amount']; 
 
 
 ?>  ريال #
								</span></font></td>
							</tr>
							<tr>
								<td  width="27%" align="center" dir="rtl">
								<p class="MsoNormal" align="center" dir="RTL">
								<font size="5">
								<span style="font-family: Droid Arabic Kufi">
								الموافق :	<? echo $row['payment_date']; ?>    

								</span></font></td>
								<td  width="23%">&nbsp;</td>
							</tr>
							<tr>
								<td  width="27%" align="right" dir="rtl">
								<p align="left"><b><font size="5">Spend on Mr. / Gentlemen</font></b></td>
								<td  width="23%">&nbsp;</td>
								<td  width="49%"><p class="MsoNormal" align="center" dir="RTL">
					 
							<font size="5">
							<span style="font-family: Droid Arabic Kufi; ">
							اصرفوا الي السيد / السادة  :  &nbsp;   

<?
 
 echo $row['exchange_name'];  ?>
   </span></font></td>
							</tr>
							
	<tr>
								<td  width="27%" align="right" dir="rtl">
								<p align="left"><b><font size="5">Amount</font></b></td>
								<td  width="23%">
<?
 
 echo $row['exchange_type'];  ?></td>
								<td  width="49%"><p class="MsoNormal" align="center" dir="RTL">
					 
							<font size="5">
							<span style="font-family: Droid Arabic Kufi; ">
							مبلغاً وقدرة  :  &nbsp;   

<?php 


 

    $num = ($pr);
  
 
require('I18N/Arabic.php'); 
$Arabic = new I18N_Arabic('Numbers'); 

$str = $Arabic->money2str($num, 'SAR', 'ar'); 

echo  $str; 
      
?>
   </span></font></td>
							</tr>							
							
							 
							<tr>
								<td  width="27%" align="right" dir="rtl">
								<p align="left"><b><font size="5">For</font></b></td>
								<td  width="23%">&nbsp;</td>
								<td  width="49%"><p class="MsoNormal" align="center" dir="RTL">
					 
							<font size="5">
							<span style="font-family: Droid Arabic Kufi; ">
							وذلك    :  &nbsp;   

<?
 
 echo $row['exchange_notes'];  ?>
   </span></font></td>
							</tr>
							 <tr>
								<td colspan="3">
								&nbsp;</td>
							</tr> 
							 <tr>
								<td colspan="3">
								&nbsp;</td>
							</tr> 
							 </table>
							</tr>
					 </table>
					   
			  &nbsp;<div class="divFooter"> 
<b><font size="5"> 
<img src="footer.jpg" width="100%"></font></b></div> 

	<b><font size="5"> 

<? } ?>
</font></b>
</div>
	<b><font size="5">
<? 

  } ?>
 

</font></b>
 

</body>
</html>
 