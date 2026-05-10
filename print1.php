<?php
error_reporting(0);
 //include('session.php'); 
  include('font2.php'); 

include ("conn.php");

?>

 <?
 	    $invoice_ID= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['invoice_ID']), ENT_QUOTES, "utf-8")); 


$result=mysqli_query($conn,"select * from invoice,customer  

 where invoice_ID='$invoice_ID' and   customer.customer_ID=invoice.customer_ID      ");
while($row=mysqli_fetch_array($result))
{
  $aqdID=$row['aqdID'];
  $aqdID=$row['aqdID'];
   $ID_user=$row['ID_user'];
?>
<!DOCTYPE html>
<html>
<head>

  <style type=text/css>
 
 


.pagebreak {  page-break-before: always;
 }
</style>

<meta charset="UTF-8">
 


<title>ملخص عقد العميل <? echo $row['customer_name'];  ?>
 رقم <?php echo $_GET['invoice_ID']; ?></title><meta http-equiv="content-type" content="text/html; charset=utf-8" />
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
 

 
 



<div align="center">                      
  <table   border=0 width=100% dir="ltr"  >
 <tr>
 <td align="center">
	<img src="header1.jpg" width="100%"></td>
 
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

<? echo $row['customer_name'];  ?>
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
					   
 <img src="Stamp.png" width="207" height="207"><div class="divFooter"> 
<img src="footer.jpg" width="100%"></div> 

</div>
 

 
 

</body>
</html><? } ?>