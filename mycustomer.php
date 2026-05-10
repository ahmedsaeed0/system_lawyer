<?php
$siteurl="kashef-sa.net"; //رابط الموقع
$sitename="kashef-sa.net";    //إسم الموقع
$webmaster_email="info@kashef-sa.net"; //بريد ادارة الموقع
?><?php
error_reporting(0);
include('session.php'); 
include('font.php'); 
include ("conn.php");
$sql="insert into user_login (username,date,time) values('$_SESSION[username]',CURDATE(),NOW()) on duplicate key update time=NOW()";
if(mysqli_query($conn,$sql))
{
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>القضايا والعقود القائمة( لم تغلق )</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="favicon.ico"/>
<script type="text/javascript">
function framePrint(whichFrame){
parent[whichFrame].focus();
parent[whichFrame].print();
}
</script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

 
<script type="text/javascript" src="jquery.js"></script>

<script type="text/javascript">
function fetch_select1(val)
{
   $.ajax({
     type: 'post',
     url: 'fetch_data1.php',
     data: {
       get_option:val
     },
     success: function (response) {
       document.getElementById("new_select1").innerHTML=response; 
     }
   });
}

$('#fileInput').change(function() {
  $('#myForm').submit();
});


$('#fileInput2').change(function() {
  $('#myForm1').submit();
});


</script>



</head>
<body class="skin-blue">
<div class="wrapper">      
<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<div class="content-wrapper">

<section class="content-header" dir=rtl>
<h1><small> القضايا والعقود </small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-body">

 

 
<?
include ("conn.php");
 
$query = "select * from  customer,invoice  where invoice.customer_ID=customer.customer_ID  and invoice_emp='$_SESSION[user_ID]' order by invoice_ID DESC";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?>        
<table id='example2'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">#  </th>
                        <th align="right"><p align="center">رقم العقد</th>
                        <th align="right"><p align="center">تاريخ العقد</th>
                        <th align="right"><p align="center">العميل  </th>
                        <th align="right"><p align="center">الجوال</th>
                        <th align="right"><p align="center">نوع القضية</th>
 
 
                        <th align="right"><p align="center">حالة العقد</th>
 
 
                        <th align="right" width=2><p align="center">ملخص_العقد</th>
 <th align="right" width=2><p align="center">الملاحظات</th>
 
 
                        <th align="right" width=2><p align="center">المواعيد</th>
 
 
                        <th align="right" width=2><p align="center">المالية</th>
 
 
                        <th align="right" ><p align="center">المرفقات</th>
 
                      </tr>
                    </thead>
                    <tbody>
                     <?php

while($row=mysqli_fetch_array($result))
{
?>
 <tr>
                        <form method="POST" action="">
                                                                        <td align="right"><p align="center"><?php $c++; echo $c; ?></td>

                        <td align="right"><p align="center"><?php echo $row['invoice_ID']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['invoice_date']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['customer_name']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['customer_mobile']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['case_type']; ?></td>

                        <td align="right"><p align="center"><font color=green><?php if($row['Approval']==0) echo 'ساري'; ?></td>

 <td align="right"><p align="center">
 <a href="print.php?invoice_ID=<?php echo $row['invoice_ID']; ?>"  class="btn btn-Success  btn-sm   " target=_blank><i class="fa fa-print "></i>    </a>

</td>
<td align="right"><p align="center"> 
<a href="sticky.php?invoice_ID=<?php echo $row['invoice_ID']; ?>"  class="btn btn-default btn-sm   "  ><i class="fa fa-sticky-note-o"></i>
<?
$query1 = "select count(*) as co from  contract_notes where invoice_ID='$row[invoice_ID]'";
$result1 = mysqli_query($conn,$query1);
while($row1=mysqli_fetch_array($result1))
{
echo $row1['co'];
}
?>   </a>
</td>

<td align="center" width=2>
<a href="adate.php?invoice_ID=<?php echo $row['invoice_ID']; ?>"  class="btn btn-default btn-sm   "  ><i class="fa fa-clock-o"></i>
<?
$query1 = "select count(*) as co from  appointments where invoice_ID='$row[invoice_ID]'";
$result1 = mysqli_query($conn,$query1);
while($row1=mysqli_fetch_array($result1))
{
echo $row1['co'];
}
?>   </a></td>

<td align="center" width=2><p align="center">
<a href="money.php?invoice_ID=<?php echo $row['invoice_ID']; ?>"  class="btn btn-Warning btn-sm   "  ><i class="fa fa-money"></i>   
<?
$query1 = "select count(*) as co from  payments where invoice_ID='$row[invoice_ID]'";
$result1 = mysqli_query($conn,$query1);
while($row1=mysqli_fetch_array($result1))
{
echo $row1['co'];
}
?></a>

</td>

<td align="center" width=2><p align="center">
<a href="attachments.php?invoice_ID=<?php echo $row['invoice_ID']; ?>"  class="btn btn-primary btn-sm   "  ><i class="fa fa-paperclip"></i>
<?
$query1 = "select count(*) as co from  contract_attachments where invoice_ID='$row[invoice_ID]'";
$result1 = mysqli_query($conn,$query1);
while($row1=mysqli_fetch_array($result1))
{
echo $row1['co'];
}
?>   </a>

</td>
                      	</form>
                      </tr>
                     


 
          
          
          
          
         

<?php 
}
 
?>
                    </tbody>
                     
                  </table> 

                  <? } ?>
                  

                 
                  </div>
</div>
</section>


</div><!-- /.content-wrapper -->
<?php include('footer.php'); ?>
    </div><!-- ./wrapper -->
  </body>
</html>

 