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
<title>التحصيل وسندات القبض</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="favicon.ico"/>
<script type="text/javascript">
function framePrint(whichFrame){
parent[whichFrame].focus();
parent[whichFrame].print();
}
</script>

 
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
<h1><small> التحصيل وسندات القبض</small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-body">



 
          
          

 <form action="" method=post>
<div class="input-group input-group-sm col-lg-12" dir=ltr>
                    <div class="input-group-btn">
                      <button type="submit" class="btn btn-Warning btn-sm"><i class='fa fa-filter btn-sm' dir=ltr></i></button>
                    </div><!-- /btn-group -->
                    <input type="text" class="form-control"   required="required"  value="<?php echo htmlspecialchars($_POST['find'] ?? ''); ?>" name="find" dir=rtl 
                    placeholder="بحث برقم الهوية /العميل /الجوال">
                  </div>
</form> 
<?php
include ("conn.php");
$find=$_POST['find'] ?? '';

if($find=="") 
$query = "select * from customer where customer.Branches in (select area_ID from user_area where user_ID='$_SESSION[user_ID]') order by customer_ID DESC limit 20 ";
else
$query = "select * from customer where  customer.Branches in (select area_ID from user_area where user_ID='$_SESSION[user_ID]') and ( customer_mobile='$find' or ID_Number='$find' or customer_name like '%$find%' ) ";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?>        
<table id='example12'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">#</th>
                        <th align="right"><p align="center">الفرع  </th>
                        <th align="right"><p align="center">رقم الملف</th>
                        <th align="right"><p align="center">رقم الهوية</th>
                        <th align="right"><p align="center">العميل</th>
                        <th align="right"><p align="center">الجوال</th>
                        <th align="right"><p align="center">الجنسية</th>
                        <th align="right"><p align="center">الجنس</th>
 
 
                        <th align="right"><p align="center">المستخدم </th>
                        <th align="right"><p align="center">تاريخ الحركة </th>
 
 
                        <th align="right"><p align="center">التحصيل وسندات القبض  </th>
 
 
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
                        <td align="right"><p align="center">
<?php $query21 = "select * from branches where Branches_ID='$row[Branches]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['Branches_name'];
}
 ?></td>
                        <td align="right"><p align="center"><?php echo $row['customer_ID']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['ID_Number']; ?></td>
                        <td align="right"><p align="center"><a href="finance.php?customer_ID=<?php echo $row['customer_ID']; ?>"><?php echo $row['customer_name']; ?></a></td>
						<td align="right"><p align="center"><?php echo $row['customer_mobile']; ?></td>						
						<td align="right"><p align="center"><?php echo $row['customer_Nationality']; ?></td>						
						<td align="right"><p align="center"><?php echo $row['customer_sex']; ?></td>						
	
                      <td align="right"><p align="center"><?php $query21 = "select * from user where ID='$row[user_ID]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['name'];
}
 ?></td>
 <td align="right"><p align="center"><?php echo $row['date']; ?></td>

<td align="center" >
<a href="finance.php?customer_ID=<?php echo $row['customer_ID']; ?>"  class="btn btn-Success btn-sm   "><i class="fa fa-money"></i> </a>
</td>

                      	</form>
                      </tr>
                     


 

<?php 
}
 
?>
                    </tbody>
                     
                  </table><?php  } else { ?>
                      <p style="text-align: center">
                   <i>  لا يوجد بيانات There are no data</i><br>
                 </p>

                  <?php } ?>
                  
                
                  
 

 

                 
                  </div>
</div>
</section>


</div><!-- /.content-wrapper -->
<?php include('footer.php'); ?>
    </div><!-- ./wrapper -->
  </body>
</html>

<?php
 

if (isset($_POST['add'])) {
 $T1 = mysqli_real_escape_string($conn,$_POST['T1']);
 $T2 = mysqli_real_escape_string($conn,$_POST['T2']); 
 $T3 = mysqli_real_escape_string($conn,$_POST['T3']); 
 $T4 = mysqli_real_escape_string($conn,$_POST['T4']); 
 $T5 = mysqli_real_escape_string($conn,$_POST['T5']); 
 $T6 = mysqli_real_escape_string($conn,$_POST['T6']); 
 $T7 = mysqli_real_escape_string($conn,$_POST['T7']); 
 $T8 = mysqli_real_escape_string($conn,$_POST['T8']); 
 $T9 = mysqli_real_escape_string($conn,$_POST['T9']); 
 $T10 = mysqli_real_escape_string($conn,$_POST['T10']); 
 $T11 = mysqli_real_escape_string($conn,$_POST['T11']); 
 $T12 = mysqli_real_escape_string($conn,$_POST['T12']); 
  $T13 = mysqli_real_escape_string($conn,$_POST['T13']); 
 $T14 = mysqli_real_escape_string($conn,$_POST['T14']); 

$query1 = "select * from customer where ID_Number='$T1'  ";
$result1 = mysqli_query($conn,$query1);
$rows1 = mysqli_num_rows($result1 );
if($rows1 > 0 )
{
echo '<script>
function myFunction() {
document.getElementById("snackbar4").style.visibility = "hidden";
}
 document.getElementById("snackbar4").style.visibility = "visible";
 window.setTimeout("hideMsg()", 1000); </script>';
?><meta http-equiv="refresh" content="1;url=<?php echo( $self ); ?>"><?php
}
else
{

 $sql="insert into user set name='$T2',username='$T1',password='Aa@654321',acount_type='5',mobile='$T3',email='$T8',Branches='1',Activation=1,stop=0";
if(mysqli_query($conn,$sql))
{
$last_id = mysqli_insert_id($conn);
}


 $sql="insert into customer set customer_ID='$last_id',ID_Number='$T1',customer_name='$T2',customer_mobile='$T3',customer_Nationality='$T4',customer_Date_Birth='$T5',customer_Occupation='$T6'
 ,customer_address='$T7',customer_mail='$T8',insurance_class='$T9',Insurance_Expiry='$T10',customer_sex='$T11',Workplace='$T12',weight='$T13',height='$T14',
 date='$synch_timestamp',user_ID='$_SESSION[user_ID]'";
if(mysqli_query($conn,$sql))
{
echo '<script>
function myFunction() {
document.getElementById("snackbar").style.visibility = "hidden";
}
 document.getElementById("snackbar").style.visibility = "visible";
 window.setTimeout("hideMsg()", 1000); </script>';
?><meta http-equiv="refresh" content="1;url=<?php echo( $self ); ?>"><?php
}




}}


 

?>