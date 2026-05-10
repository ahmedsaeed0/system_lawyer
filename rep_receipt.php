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
<title>تقرير بالايرادات</title>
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
<h1><small>تقرير بالايرادات</small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-body">




          
          

 
 
 <p style="text-align: left"> <a href="" class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> البحث والاستعلام</a></p>
<div class="example-modal">
            <div class="modal" id="myModal" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5"> تحديد الفترة</font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
                  
 <div class="row">
 
<div class="form-group col-lg-6">
<label>بداية الفترة</label> 
<input  name="start_date"   type=date size="20"  value="<?php echo date('Y-m-d'); ?>"  required="required"   class="form-control input-sm"  > 
</div>



<div class="form-group col-lg-6">
<label>نهاية الفترة  </label> 
<input  name="end_date"   type=date size="20"  value="<?php echo date('Y-m-d'); ?>"  required="required"   class="form-control input-sm"  > 
 
</div>

 

 

                     
                </div>                    
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
                    <input type="submit" class="btn btn-success " value="تنفيذ البحث" name="add">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>

 
<?php
if (isset($_POST['add'])) {

include ("conn.php");
$query = "select * from  payments,invoice,customer where payment_date>='$_POST[start_date]' and payment_date<='$_POST[end_date]'  and
 payments.invoice_ID=invoice.invoice_ID and customer.customer_ID=invoice.customer_ID  and customer.Branches in (select area_ID from user_area where user_ID='$_SESSION[user_ID]')   order by payment_ID DESC";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?>        
<table id='example12'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">رقم السند</th>
                        <th align="right"><p align="center">تاريخ السند</th>
                        <th align="right"><p align="center">المبلغ  </th>
                        <th align="right"><p align="center">الضريبة  </th>
                        <th align="right"><p align="center">اجمالي المبلغ</th>
                        <th align="right"><p align="center">طريق الدفع</th>
 
 
                        <th align="right"><p align="center">العميل  </th>
 
 
                        <th align="right"><p align="center">العميل</th>
 
 
                        <th align="right"><p align="center">رقم العقد</th>
                        <th align="right"><p align="center">المستخدم </th> 
 
                        <th align="right" ><p align="center">السند</th>
 
 
                      </tr>
                    </thead>
                    <tbody>
                     <?php

while($row=mysqli_fetch_array($result))
{
?>
 <tr>
                        <form method="POST" action="">
                        <td align="right"><p align="center"><?php echo $row['payment_ID']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['payment_date']; ?></td>
                        <td align="right"><p align="center"><?php echo  number_format($row[amount]/1.15,2); $all=$all+($row[amount]/1.15); ?></td>
                        <td align="right"><p align="center"><?php echo number_format($row[amount]-($row[amount]/1.15),2);  $all2=$all2+($row[amount]-($row[amount]/1.15)); ?></td>
                        <td align="right"><p align="center"><?php echo $row['amount']; $all3=$all3+$row['amount']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['payments_type']; ?></td>

<td align="right"><p align="center">
<?php $query21 = "select * from branches where Branches_ID='$row[Branches]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['Branches_name'];
}
 ?></td>
                        <td align="right"><p align="center"><?php echo $row['customer_name']; ?></td>

<td align="right"><p align="center"><?php echo $row['invoice_ID']; ?></td>
                        <td align="right"><p align="center"><?php $query21 = "select * from user where ID='$row[user_ID]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['name'];
}
 ?></td> 
 
 
 
<td align="center" width=2><p align="center">
<a href="print_money.php?payment_ID=<?php echo $row['payment_ID']; ?>"  class="btn btn-primary btn-sm   "  ><i class="fa fa-print"></i>   </a>

</td>

                      	</form>
                      </tr>
                     


 
          
         

<?php 
}
 
?>
                    <tr>
                        <td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td>
                        <td align="right"><p align="center"><b><?php echo number_format($all,2); ?></b></td>
                        <td align="right"><p align="center"><b><?php echo number_format($all2,2); ?></b></td>
                        <td align="right"><p align="center"><b><?php echo number_format($all3,2); ?></b></td>
                        <td align="right">&nbsp;</td>

                        <td align="right">&nbsp;</td>

                        <td align="right">&nbsp;</td>

<td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td> 
 
 
 
<td align="center" width=2>

</td>

                      </tr>
                     

    <tr>
                        <td align="right" bgcolor="#CCCCCC">&nbsp;</td>
                        <td align="right" bgcolor="#CCCCCC">&nbsp;</td>
                        <td align="right" bgcolor="#CCCCCC">&nbsp;</td>
                        <td align="right" bgcolor="#CCCCCC">&nbsp;</td>
                        <td align="right" bgcolor="#CCCCCC">&nbsp;</td>
                        <td align="right" bgcolor="#CCCCCC">&nbsp;</td>

                        <td align="right" bgcolor="#CCCCCC">&nbsp;</td>

                        <td align="right" bgcolor="#CCCCCC">&nbsp;</td>

<td align="right" bgcolor="#CCCCCC">&nbsp;</td>
                        <td align="right" bgcolor="#CCCCCC">&nbsp;</td> 
 
 
 
<td align="center" width=2 bgcolor="#CCCCCC">

</td>

                      </tr>
 
<?php          
 include ("conn.php");
$query1 = "select sum(amount) as amount,payments_type from  payments,invoice,customer where payment_date>='$_POST[start_date]' and payment_date<='$_POST[end_date]'  and
 payments.invoice_ID=invoice.invoice_ID and customer.customer_ID=invoice.customer_ID  group by  payments_type";
 $result1 = mysqli_query($conn,$query1);
while($row1=mysqli_fetch_array($result1))
{
?>         

                
                     


 
                    <tr>
                        <td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td>
                        <td align="right"><p align="center"><?php echo $row1['amount']; ?> </span></td>
                        <td align="center"><p align="center"><?php echo $row1['payments_type']; ?></span></td>

                        <td align="center">&nbsp;</td>

                        <td align="center"></td>

<td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td> 
 
 
 
<td align="center" width=2>

</td>

                      </tr>
                     

<?php } ?>
 
          
         

                    </tbody>
                     
                  </table> 

                  <?php }} ?>
                  

                 
                  </div>
</div>
</section>


</div><!-- /.content-wrapper -->
<?php include('footer.php'); ?>
    </div><!-- ./wrapper -->
  </body>
</html>

 