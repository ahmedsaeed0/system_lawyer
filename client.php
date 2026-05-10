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
<title>طالب الفحوصات</title>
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
<h1><small> تسجيل طالب فحوصات جديد
</small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-body">



<div class="example-modal">
            <div class="modal" id="myModal" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">اضافة جديد</font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
                  
 <div class="row">
 
<div class="form-group col-lg-6">
<label>رقم الهوية / جواز السفر <font color=red>*</font></label>
<input  name="T1"   value="<?php echo $row['ID_Number']; ?>" size="20" onkeypress="fetch_select1(this.value);" onclick="fetch_select1(this.value);" onchange="fetch_select1(this.value); "  required="required"   class="form-control input-sm"  >
</div>



<div class="form-group col-lg-6">
<label>العميل<font color=red>*</font></label>
<input  name="T2"   value="<?php echo $row['patient_name']; ?>" size="20"   required="required"   class="form-control input-sm"  >
</div>

<div   class="form-group col-lg-12" id="new_select1">
</div>

<div class="form-group col-lg-6">
<label>الجوال <font color=red>*</font></label>
<input  name="T3"   value="<?php echo $row['patient_mobile']; ?>"   pattern="[0]{1}[5]{1}[0-9]{8}"   title="الحقل يجب ان يحتوي علي رقم فقط ويحتوي علي 10 ارقام يبدء 05xxxxxxxx" size="20"   required="required"   class="form-control input-sm"  >
</div>

                  
<div class="form-group col-lg-6">
<label> الجنسية<font color=red>*</font></label>
<select  size="1" name="T4"   required    style="width: 100%;"  class="form-control input-sm select2">
<option><?php echo $row['Nationality_ar']; ?></option>
<?php
include ("conn.php");
$query = "select * from nationality order by code";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
?>
<option value="<?php echo $row['Nationality_ar']; ?>"><?php echo $row['code']; ?> - <?php echo $row['Nationality_ar']; ?></option>
<?php } } ?>
</select>
</div>

<div class="form-group col-lg-6">
<label>الجنس<font color=red>*</font></label>
<select  size="1" name="T11"   required    style="width: 100%;"  class="form-control input-sm select2">
<option><?php echo $row['patient_sex']; ?></option>
<option>ذكر</option>
<option>انثى</option>
</select>
</div>

                   
<div class="form-group col-lg-6">
<label>العمر</label>
<input  name="T5"     value="<?php echo $row['patient_Date_Birth']; ?>" size="20"      class="form-control input-sm"  >
</div>
 
<div class="form-group col-lg-6">
<label>المهنة / الوظيفة</label>
<input  name="T6"   value="<?php echo $row['patient_Occupation']; ?>" size="20"      class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>مكان العمل</label>
<input  name="T12"   value="<?php echo $row['Workplace']; ?>" size="20"      class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>العنوان</label>
<input  name="T7"   value="<?php echo $row['patient_address']; ?>" size="20"      class="form-control input-sm"  >
</div>



<div class="form-group col-lg-6">
<label>شركة التأمين</label>
<select  size="1" name="T8"        style="width: 100%;"  class="form-control input-sm select2">
<option><?php echo $row['Nationality_ar']; ?></option>
<?php
include ("conn.php");
$query = "select * from  insurance where stop=1 order by name";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
?>
<option value="<?php echo $row['ID']; ?>"><?php echo $row['name']; ?></option>
<?php } } ?>
</select>
</div>

<div class="form-group col-lg-6">
<label>فئة التأمين</label>
<input  name="T9"   value="<?php echo $row['insurance_class']; ?>" size="20"      class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>تاريخ انتهاء التأمين  </label>
<input  type=date name="T10"   value="<?php echo $row['Insurance_Expiry']; ?>" size="20"      class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>الوزن      </label>
<input    name="T13"   value="<?php echo $row['weight']; ?>" size="20"      class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>الطول      </label>
<input    name="T14"   value="<?php echo $row['height']; ?>" size="20"      class="form-control input-sm"  >
</div>
                   
 
                     
                     
                </div>                    
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
                    <input type="submit" class="btn btn-success " value="حفظ" name="add">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
          
          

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
$query = "select * from patient order by patient_ID DESC limit 20 ";
else
$query = "select * from patient where  ( patient_mobile='$find' or ID_Number='$find' or patient_name like '%$find%' ) ";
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
 
 
                        <th align="right"><p align="center">سجل العميل</th>
 
 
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
                        <td align="right"><p align="center"><?php echo $row['patient_ID']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['ID_Number']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['patient_name']; ?></td>
						<td align="right"><p align="center"><?php echo $row['patient_mobile']; ?></td>						
						<td align="right"><p align="center"><?php echo $row['patient_Nationality']; ?></td>						
						<td align="right"><p align="center"><?php echo $row['patient_sex']; ?></td>						
	
                      <td align="right"><p align="center"><?php $query21 = "select * from user where ID='$row[user_ID]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['name'];
}
 ?></td>
 <td align="right"><p align="center"><?php echo $row['date']; ?></td>

<td align="center" >
<a href="invoice.php?patient_ID=<?php echo $row['patient_ID']; ?>"  class="btn btn-Success btn-sm   "><i class="fa fa-plus"></i> </a>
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
                <a href="" class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> 
					<i>تسجيل جديد New Registration</i></a></p>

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

$query1 = "select * from patient where ID_Number='$T1'  ";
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
 $sql="insert into patient set ID_Number='$T1',patient_name='$T2',patient_mobile='$T3',patient_Nationality='$T4',patient_Date_Birth='$T5',patient_Occupation='$T6'
 ,patient_address='$T7',Insurance_company='$T8',insurance_class='$T9',Insurance_Expiry='$T10',patient_sex='$T11',Workplace='$T12',weight='$T13',height='$T14',
 date='$synch_timestamp',user_ID='$_SESSION[user_ID]'";
if(mysqli_query($conn,$sql))
{
$last_id = mysqli_insert_id($conn);
echo '<script>
function myFunction() {
document.getElementById("snackbar").style.visibility = "hidden";
}
 document.getElementById("snackbar").style.visibility = "visible";
 window.setTimeout("hideMsg()", 1000); </script>';
?><meta http-equiv="refresh" content="1;url=<?php echo( $self ); ?>"><?php
}
}}


elseif(isset($_POST['edit'])) {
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
 $iddd = mysqli_real_escape_string($conn,$_POST['iddd']); 
 

$sql="update 	patient set ID_Number='$T1',patient_name='$T2',patient_mobile='$T3',patient_Nationality='$T4',patient_Date_Birth='$T5',patient_Occupation='$T6'
 ,patient_address='$T7',Insurance_company='$T8',insurance_class='$T9',Insurance_Expiry='$T10',patient_sex='$T11',
 Workplace='$T12',weight='$T13',height='$T14',date='$synch_timestamp',user_ID='$_SESSION[user_ID]' where patient_ID='$iddd'";

if(mysqli_query($conn,$sql))
{
$last_id = mysqli_insert_id($conn);
echo '<script>
function myFunction() {
document.getElementById("snackbar2").style.visibility = "hidden";
}
 document.getElementById("snackbar2").style.visibility = "visible";
 window.setTimeout("hideMsg()", 1000); </script>';
?><meta http-equiv="refresh" content="1;url=<?php echo( $self ); ?>"><?php
}
}

elseif(isset($_POST['delete'])) {
 $idd = mysqli_real_escape_string($conn,$_POST['idd']); 

$sql="delete from 	patient  where patient_ID='$idd'";
if(mysqli_query($conn,$sql))
{
$last_id = mysqli_insert_id($conn);
echo '<script>
function myFunction() {
document.getElementById("snackbar3").style.visibility = "hidden";
}
 document.getElementById("snackbar3").style.visibility = "visible";
 window.setTimeout("hideMsg()", 2000); </script>';
?><meta http-equiv="refresh" content="1;url=<?php echo( $self ); ?>"><?php
}
}
 

?>