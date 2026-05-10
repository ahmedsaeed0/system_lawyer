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
  include('font2.php'); 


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


<title>فاتورة ضريبية رقم <?php echo $_GET['payment_ID']; ?></title><meta http-equiv="content-type" content="text/html; charset=utf-8" />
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
 

 
 <? for($x=1;$x<=1;$x++){ ?>    

 <?
 	    $Paid_ID= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['payment_ID']), ENT_QUOTES, "utf-8")); 


$result=mysqli_query($conn,"select * from payments,invoice,customer  

 where payment_ID='$Paid_ID' and payments.invoice_ID=invoice.invoice_ID and customer.customer_ID=invoice.customer_ID      ");
while($row=mysqli_fetch_array($result))
{
  $aqdID=$row['aqdID'];
  $aqdID=$row['aqdID'];
   $ID_user=$row['ID_user'];
?>

<div align="center">                      
  <table   border=0 width=100% dir="ltr"  >
 <tr>
 <td align="center">
	<img src="header.jpg" width="100%"></td>
 
 </tr>
 </table>  

 
 
				<table border="0" width="100%" cellspacing="0" cellpadding="0" height="21">
					<tr>
							<td  >
						<table border="0" width="100%" style="border-collapse: collapse"  >
							<tr>
								<td  colspan="3">
								<p align="center"><b>
								<font face="Droid Arabic Kufi">فاتورة ضريبية<br>
								<u>Tax Invoice</u></font></b></td>
							</tr>
							<tr>
								<td  width="50%" align="left" dir="ltr">
								<p class="MsoNormal" align="center" dir="RTL" style="direction: ltr; text-align: left">
								<font size="2">
								<span style="font-family: Droid Arabic Kufi">Invoice Number
					 						: <?
 
echo $ID=$row['payment_ID'];
 
 
 ?>  
								</span></font></td>
								<td  width="1%">&nbsp;</td>
								<td  width="49%">
								<p dir="RTL" align="center" class="MsoNormal">
								<font size="2">
								<span style="font-family: Droid Arabic Kufi">رقم الفاتورة  
					 						: <?
 
echo $ID=$row['payment_ID'];
 
 
 ?>  
								</span></font></td>
							</tr>
							<tr>
								<td  width="50%" align="left" dir="ltr">
								<p class="MsoNormal" align="center" dir="RTL" style="direction: ltr; text-align: left">
								<font size="2">
								<span style="font-family: Droid Arabic Kufi">Invoice Issue Date:	<? echo $row['payment_date']; ?>    

								</span></font></td>
								<td  width="1%">&nbsp;</td>
								<td  width="49%">
								<p dir="RTL" align="center" class="MsoNormal">
								<font size="2">
								<span style="font-family: Droid Arabic Kufi">تاريخ إصدار الفاتورة :	<? echo $row['payment_date']; ?>   
								</span></font></td>
							</tr>
							<tr>
								<td  width="50%" align="left">
								<p class="MsoNormal" align="center" dir="RTL" style="direction: ltr; text-align: left">
					 
							<font size="2">
							<span style="font-family: Droid Arabic Kufi; ">
							Customer Name:  &nbsp;   

<?
 
//echo $row['customer_name'];  ?>
   </span></font></td>
								<td  width="1%">&nbsp;</td>
								<td  width="49%"><p class="MsoNormal" align="center" dir="RTL">
					 
							<font size="2">
							<span style="font-family: Droid Arabic Kufi; ">
							اسم العميل:  &nbsp;   

<?
 
 echo $row['customer_name'];  ?>
   </span></font></td>
							</tr>
							<tr>
								<td height="29" width="50%" align="left">
								<p class="MsoNormal" align="center" dir="RTL" style="direction: ltr; text-align: left">
					 
							<font size="2">
							<span style="font-family: Droid Arabic Kufi; ">
							  Nationality:  &nbsp;   

<?
$query8 = "select * from nationality where Nationality_ar='$row[customer_Nationality]'";
$result8 = mysqli_query($conn,$query8);
while($row8=mysqli_fetch_array($result8))
 {
echo $row8['Nationality_en'];
 }
 ?>
   </span></font></td>
								<td height="29" width="1%">
								<p class="MsoNormal" align="center" dir="RTL">&nbsp;</td>
								<td height="29" width="49%">
								<p dir="RTL" class="MsoNormal" align="center">
					 
							<font size="2">
							<span style="font-family: Droid Arabic Kufi; ">
							الجنسية  :  &nbsp;   

<?
 
 echo $row['customer_Nationality'];  ?>
   </span></font></td>
							</tr>
							<tr>
								<td height="29" width="50%" align="left">
								<p class="MsoNormal" align="center" dir="RTL" style="direction: ltr; text-align: left">
								<font size="2">
								<span style="font-family: Droid Arabic Kufi">ID 
								Number : <?
 
 echo $row['ID_Number'];  ?>
</span></font></td>
								<td height="29" width="1%">
								&nbsp;</td>
								<td height="29" width="49%">
								<p align="center" class="MsoNormal" dir="RTL">
								<font size="2">
								<span style="font-family: Droid Arabic Kufi">رقم 
								الجوال : <?
 
 echo $row['customer_mobile'];  ?>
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
					 <table border="1" width="100%" cellpadding="2" style="border-collapse: collapse; border-right-width:0px; border-bottom-width:0px; border-top-width:0px" dir="ltr" >
					<tr>
						<td align="center"  width="15%" dir="rtl"   style="border-top-color: #C0C0C0; border-top-width: 1px" bgcolor="#0F9497">
						<p align="center" dir="rtl">
						<b>
						<font face="Droid Arabic Kufi" size="2"  color="#FFFFFF">
						السعر الاجمالي</font></b></td>
						<td align="center"  width="20%" dir="rtl"   style="border-top-color: #C0C0C0; border-top-width: 1px" bgcolor="#0F9497">
						<p align="center" dir="rtl">
						<b>
						<font face="Droid Arabic Kufi" size="2"  color="#FFFFFF">
						طريقة الدفع</font></b></td>
						<td  dir="rtl" width="60%"   style="border-top-color: #C0C0C0; border-top-width: 1px" bgcolor="#0F9497">
						<p align="center" dir="rtl">
						<b>
						<font face="Droid Arabic Kufi" size="2"  color="#FFFFFF">
						تفاصيل الخدمة</font></b></td>
						<td align="center"   dir="rtl" style="border-right-color: #808080; border-right-width: 1px; border-top-color:#C0C0C0; border-top-width:1px" width="3%"   bgcolor="#0F9497">
						<p align="center" dir="rtl">
						<b>
						<font face="Droid Arabic Kufi" size="2" color="#FFFFFF">
						م</font></b></td>
					</tr>
 				
					<tr>
						<td align="center" width="15%" dir="rtl" height="30">
						
						
						<b>
						
						<font color="#000000" face="Droid Arabic Kufi" size="2">
						
					<? echo $pr=$row['amount']; ?></font></b></td>
						<td align="center" width="20%" dir="rtl"  >
						<p dir="rtl">
						<b>
						<font color="#000000" face="Droid Arabic Kufi" size="2"><?   $pr=$row['amount']; ?><? echo $row['payments_type']; ?></font></b></td>
						<td dir="rtl" width="60%"  >
						<font face="Droid Arabic Kufi" size="2" color="#000000">
						<p align="center"><b><? echo $row['Details']; ?></b></font></td>
						<td align="center" dir="rtl" style="border-right-color: #808080; border-right-width: 1px" width="3%"  >
						<font face="Droid Arabic Kufi" size="2" color="#F37F3B">
						<b>
						1 </b></td>
					</tr>   	
 				
					<tr>
						<td align="center" width="15%" dir="ltr" style="border-bottom:1px solid #808080; border-left-style:solid; border-left-width:1px; border-right-style:solid; border-right-width:1px; border-top-style:solid; border-top-width:1px"    bgcolor="#0F9497">
						<b>
						<p>
						<font color="#FFFFFF" face="Droid Arabic Kufi" size="2">
						 
						 <?  echo number_format($pr/1.15,2); ?> ريال</font></b></td>
						<td align="center" dir="rtl" style="border-style:solid; border-width:1px; "   colspan="3">
						
<p align="right" dir="rtl"><span lang="ar-sa">
<font color="#000000" face="Droid Arabic Kufi" size="2"><b>الإجمالي 
غير شامل ضريبة القيمة المضافة</b></font></span></td>
					</tr>






					 
					<tr>
						<td align="center" width="15%" dir="ltr" style="border-bottom:1px solid #808080; border-left-style:solid; border-left-width:1px; border-right-style:solid; border-right-width:1px; border-top-style:solid; border-top-width:1px"    bgcolor="#0F9497">
						<b>
						<font color="#FFFFFF" face="Droid Arabic Kufi" size="2">
						
						<?  echo  $vat=number_format($pr-($pr/1.15),2);
						$vat=$pr-($pr/1.15);  ?> ريال
						
						
						 </font></b></td>
						<td align="center" dir="rtl" style="border-style:solid; border-width:1px; "   colspan="3">
						
<p align="right"><span lang="ar-sa">
<font color="#000000" face="Droid Arabic Kufi" size="2"><b>ضريبة القيمة 
المضافة <?   if($row['cors']=="دبلوم" and $row['Nationality']=='سعودي') echo 0; else   echo  15; ?>%</b></font></span></td>
					</tr>






					 
					<tr>
						<td align="center" width="15%" dir="ltr" style="border-bottom:1px solid #808080; border-left-style:solid; border-left-width:1px; border-right-style:solid; border-right-width:1px; border-top-style:solid; border-top-width:1px"    bgcolor="#0F9497">
						 <p>
							<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><b>
						 <?  echo number_format($pr,2); ?> ريال</b></font></td>
						<td align="center" dir="rtl" style="border-style:solid; border-width:1px; "   colspan="3">
						
<p align="right"><font color="#000000" face="Droid Arabic Kufi" size="2"><b>المجموع شامل ضريبة القيمة المضافة</b></font></td>
					</tr>






					 
					<tr>
						<td align="center" dir="ltr" style="border-bottom:1px solid #808080; border-left-style:solid; border-left-width:1px; border-right-style:solid; border-right-width:1px; border-top-style:solid; border-top-width:1px"    bgcolor="#0F9497" colspan="4">
						 <font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><?php 


 

 
       $num=  round($pr,2) ;  
 
require('I18N/Arabic.php'); 
$Arabic = new I18N_Arabic('Numbers'); 

$str = $Arabic->money2str($num, 'SAR', 'ar'); 

echo  $str; 
      
?> </font></td>
					</tr>

</table> 
			 <table border="0" width="95%" cellspacing="0" cellpadding="0">
					<tr>
						<td  align="center"   valign="bottom" colspan="2">
						 
						<table border="0" width="100%">
							<tr>
								<td width="123">
								
<?php
 
$seller_name= "شركة خبرة للمحاماة والإستشارات القانونية والتحكيم";
$seller_tax="310749550100003";
$invoice_date = $row['payment_date'];
$invoice_amount= $pr;
$invoice_tax_amount = $vat;

// data:image/png;base64, .........
$displayQRCodeAsBase64 = GenerateQrCode::fromArray([
    new Seller($seller_name), // seller name
    new TaxNumber($seller_tax), // seller tax number
    new InvoiceDate($invoice_date), // invoice date as Zulu ISO8601 @see https://en.wikipedia.org/wiki/ISO_8601
    new InvoiceTotalAmount($invoice_amount), // invoice total amount
    new InvoiceTaxAmount($invoice_tax_amount) // invoice tax amount
    // TODO :: Support others tags
])->render();
 
?>

 <img src="<?= $displayQRCodeAsBase64?>" height="150"  alt="QR Code" />								
								
								
								
 
								
								
								
								</td>
								<td> </td>
							</tr>
						</table>
						</td>
						<td width="49%" align="center" colspan="2" background="p1.jpg">
						 <p align="left">
							&nbsp;</td>
					</tr>
					 
				 
					 
					 
					</table><img src="Stamp.png" width="207" height="207"><div class="divFooter"> 
<img src="footer.jpg" width="100%"></div> 

<? } ?>
</div>
<? 

  } ?>
 

</body>
</html>
 