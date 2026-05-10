<?php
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
<title>تقرير بالمصروفات والايرادات من الفترة <?php echo $_POST['start_date']; ?> الي الفترة <?php echo $_POST['end_date']; ?></title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="favicon.ico"/>
<script type="text/javascript">
function framePrint(whichFrame){
parent[whichFrame].focus();
parent[whichFrame].print();
}
</script>

 



</head>
<body class="skin-blue">
<div class="wrapper">      
<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<div class="content-wrapper">

<section class="content-header" dir=rtl>
<h1><small>تقرير بالمصروفات والايرادات من الفترة <?php echo $_POST['start_date']; ?> الي الفترة <?php echo $_POST['end_date']; ?></small></h1>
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
          
          
 
          
<table  id='example12'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">#</th>
                        <th align="right"><p align="center">التاريخ</th>
                        <th align="right"><p align="center">المصروفات</th>
                        <th align="right"><p align="center">الايرادات</th>
                      </tr>
                    </thead>
                    <tbody>

<?php      $date = $_POST['start_date'];
	$end_date = $_POST['end_date'];
	while (strtotime($date) <= strtotime($end_date)) {
 
 
 
$c++;
 ?><tr>
 
                        <td align="right"><p align="center"><?php echo $c; ?></td>
                        <td align="right"><p align="center"><?php echo $date; ?></td>
                        <td align="right"><p align="center">
<?php 
$sum1=0; 
$query = "select sum(exchange_amount) as sum1 from expenses where exchange_date='$date'  and Branches in (select area_ID from user_area where user_ID='$_SESSION[user_ID]')";
$result = mysqli_query($conn,$query);
while($row=mysqli_fetch_array($result))
{
echo $sum1=$row['sum1'];
}                        
                        
                        
                        $all=$all+$sum1; ?></td>
                        <td align="right"><p align="center">
<?php 
$sum2=0; 
$query = "select sum(payments.amount) as sum2 from payments,invoice,customer where payment_date='$date' and payments.invoice_ID=invoice.invoice_ID and customer.customer_ID=invoice.customer_ID   
and customer.Branches in (select area_ID from user_area where user_ID='$_SESSION[user_ID]') ";
$result = mysqli_query($conn,$query);
while($row=mysqli_fetch_array($result))
{
echo $sum2=$row['sum2'];
}                        
                        
                        
                        $all2=$all2+$sum2; ?>                        
                        
                        </td>

 
                      </tr>
                      
                
<?php 
					 $date = date ("Y-m-d", strtotime("+1 day", strtotime($date)));

}
 
?>
                    <tr>
 
                        <td align="right">&nbsp;</td>
                        <td align="right"><p align="center"><i><b>الاجمالي</b></i></td>
                        <td align="right"><p align="center"><i><b><?php echo $all; ?></b></i></td>
                        <td align="right"><p align="center"><i><b><?php echo $all2; ?></b></i></td>

 
                      </tr>
                      
                    <tr>
 
                        <td align="center">&nbsp;</td>
                        <td align="center">&nbsp;</td>
                        <td align="center">الصافي</td>
                        <td align="center"><p align="center">
						<font color="#FF0000"><i><b><?php echo $all2-$all; ?></b></i></font></td>

 
                      </tr>
                      
                    </tbody>
                     
                  </table>
 

                  
 

 

                 
                  </div>
</div>
</section>


</div><!-- /.content-wrapper -->
<?php include('footer.php'); ?>
    </div><!-- ./wrapper -->
  </body>
</html>
 