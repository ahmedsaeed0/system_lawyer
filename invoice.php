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
<title>القضايا والعقود</title>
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
<h1><small> القضايا والعقود</small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-body">




          
          

 
<?php
include ("conn.php");
$customer_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['customer_ID']), ENT_QUOTES, "utf-8"));
$query = "select * from customer	 where customer.Branches in (select area_ID from user_area where user_ID='$_SESSION[user_ID]') and customer_ID='$customer_ID1' ";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?>        
<table id='example122'  class="table table-bordered table-striped"  >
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
 
 
                        <th align="right" ><p align="center"></th>
 
 
                        <th align="right" >&nbsp;</th>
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
                        <td align="right"><p align="center"><?php echo $row['customer_name']; ?></td>
						<td align="right"><p align="center"><?php echo $customer_mobile=$row['customer_mobile']; ?></td>						
						<td align="right"><p align="center"><?php echo $customer_Nationality=$row['customer_Nationality']; ?></td>						
						<td align="right"><p align="center"><?php echo $row['customer_sex']; ?></td>						
	
                      <td align="right"><p align="center"><?php $query21 = "select * from user where ID='$row[user_ID]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['name'];
}
 ?></td>
 <td align="right"><p align="center"><?php echo $row['date']; ?></td>

<td align="center" width=2>
<a href="" data-id="<?php echo $row['customer_ID']; ?>" data-target="#myModaEdit<?php echo $row['customer_ID']; ?>" data-toggle="modal" class="btn btn-info btn-sm   "><i class="fa fa-pencil"></i> </a>
</td>
<td align="center" width=2>

<a href="" data-id="<?php echo $row['customer_ID']; ?>"  data-target="#myModaDelete<?php echo $row['customer_ID']; ?>" data-toggle="modal" class="btn btn-danger btn-sm  "><i class="fa fa-trash-o "></i></a>
</td>
                      	</form>
                      </tr>
                     



                      <div class="example-modal">
            <div class="modal" id="myModaDelete<?php echo $row['customer_ID']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
               <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">حذف بيانات : <?php echo $row['customer_name']; ?></font><font size="5"></font></b>
					<input  type=hidden name="idd"   size="20"   value="<?php echo $row['customer_ID']; ?>" required="required"   class="form-control"  >

                  </div>
                  <div class="modal-body">
                  
<div class="row">
<div class="form-group col-lg-12">
<b><label>هل تريد حقًا حذف هذه البيانات ؟</label></b>
<input  type=hidden type="text" name="id" id="bookId" value=""/>
</div>
</div>                    
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
<?php if($_SESSION['acount_type']==1) { ?><input type="submit" class="btn btn-danger"  value="حذف" name="delete"><?php } else { ?>
لا يوجد صلاحية الحذف
<?php } ?>
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
          
          
          <div class="example-modal">
            <div class="modal" id="myModaEdit<?php echo $row['customer_ID']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">                <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">تعديل بيانات : <?php echo $row['customer_name']; ?></font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
 
 					<input  type=hidden name="iddd"   size="20"   value="<?php echo $row['customer_ID']; ?>" required="required"   class="form-control"  >

                  

<div class="row">
<div class="form-group col-lg-3">
                      <label>الفرع</label>
 
 <select style="font-family: Arial"  size="1" name="branches"   required    class="form-control"  >
<?php 
$query2 = "select * from branches  where  Branches_ID='$row[Branches]' ";
$result2 = mysqli_query($conn,$query2);
$rows2 = mysqli_num_rows($result2 );
if($rows2 > 0 )
{
while($row2=mysqli_fetch_array($result2))
{
?>
<option value="<?php echo $row2['Branches_ID']; ?>"><?php echo $row2['Branches_name']; ?></option>
<?php } } ?>

<option></option>
 

 
<?php 
$query2 = "select * from branches    ";
$result2 = mysqli_query($conn,$query2);
$rows2 = mysqli_num_rows($result2 );
if($rows2 > 0 )
{
while($row2=mysqli_fetch_array($result2))
{
?>
<option value="<?php echo $row2['Branches_ID']; ?>"><?php echo $row2['Branches_name']; ?></option>
<?php } } ?>
</select>
</div>
		
		
		
		
		
		
<div class="form-group col-lg-3">
<label>رقم الهوية / جواز السفر <font color=red>*</font></label>
<input  name="T1"   value="<?php echo $row['ID_Number']; ?>" size="20" onkeypress="fetch_select1(this.value);" onclick="fetch_select1(this.value);" onchange="fetch_select1(this.value); "  required="required"   class="form-control input-sm"  >
</div>



<div class="form-group col-lg-6">
<label>العميل<font color=red>*</font></label>
<input  name="T2"   value="<?php echo $row['customer_name']; ?>" size="20"   required="required"   class="form-control input-sm"  >
</div>

<div   class="form-group col-lg-12" id="new_select1">
</div>

<div class="form-group col-lg-6">
<label>الجوال <font color=red>*</font></label>
<input  name="T3"   value="<?php echo $row['customer_mobile']; ?>"   pattern="[0]{1}[5]{1}[0-9]{8}"   title="الحقل يجب ان يحتوي علي رقم فقط ويحتوي علي 10 ارقام يبدء 05xxxxxxxx" size="20"   required="required"   class="form-control input-sm"  >
</div>

                  
<div class="form-group col-lg-6">
<label> الجنسية<font color=red>*</font></label>
<select  size="1" name="T4"   required    style="width: 100%;"  class="form-control input-sm select2">
<option><?php echo $row['customer_Nationality']; ?></option>
<option></option>
<?php
include ("conn.php");
$query2 = "select * from nationality order by code";
$result2 = mysqli_query($conn,$query2);
$rows2 = mysqli_num_rows($result2 );
if($rows2 > 0 )
{
while($row2=mysqli_fetch_array($result2))
{
?>
<option value="<?php echo $row2['Nationality_ar']; ?>"><?php echo $row2['code']; ?> - <?php echo $row2['Nationality_ar']; ?></option>
<?php } } ?>
</select>
</div>

<div class="form-group col-lg-6">
<label>الجنس<font color=red>*</font></label>
<select  size="1" name="T11"   required    style="width: 100%;"  class="form-control input-sm select2">
<option><?php echo $row['customer_sex']; ?></option>
<option></option>
<option>ذكر</option>
<option>انثى</option>
</select>
</div>

                   
<div class="form-group col-lg-6">
<label>العمر</label>
<input  name="T5"    value="<?php echo $row['customer_Date_Birth']; ?>" size="20"      class="form-control input-sm"  >
</div>
 
<div class="form-group col-lg-6">
<label>المهنة / الوظيفة</label>
<input  name="T6"   value="<?php echo $row['customer_Occupation']; ?>" size="20"      class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>مكان العمل</label>
<input  name="T12"   value="<?php echo $row['Workplace']; ?>" size="20"      class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>العنوان</label>
<input  name="T7"   value="<?php echo $row['customer_address']; ?>" size="20"      class="form-control input-sm"  >
</div>



<div class="form-group col-lg-6">
<label>البريد الالكتروني  </label>
<input  name="T8"   value="<?php echo $row['customer_mail']; ?>" size="20"      class="form-control input-sm"  >
</div>

 
 
                     
                     
                </div>                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
                    <input type="submit" class="btn btn-success " value="حفظ التغييرات" name="edit">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
          
          
          
          
          
          
          
         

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
                  
                
                  
 
<br><p style="text-align: left"> <a href="" class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> إنشاء عقد جديد للعميل </a></p>
<div class="example-modal">
            <div class="modal" id="myModal" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">انشاء عقد جديد للعميل</font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
                  
 <div class="row">
 
<div class="form-group col-lg-6">
<label>مسلسل</label> : 
<?php
$customer_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['customer_ID']), ENT_QUOTES, "utf-8"));

$query = "select max(invoice_ID) as invoice_ID from  invoice";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
echo $row['invoice_ID']+1;
}
}
?>
</div>



<div class="form-group col-lg-6">
<label>تاريخ     </label> : <?php echo $date; ?>
 
</div>

<div class="form-group col-lg-3">
<label>رقم العقد<font color=red>*</font></label>
<input  name="contract_number"    size="20"   required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-3">
<label>رقم الوكالة<font color=red>*</font></label>
<input  name="Agency_number"    size="20"   required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-3">
<label>تاريخ العقد<font color=red>*</font></label>
<input  name="contract_date"   id="hijri-date-input" size="20"   required="required"   class="form-control input-sm"  >
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.1/moment.min.js"></script>
    <script src="js/bootstrap-hijri-datepicker.min.js"></script>
    <script type="text/javascript">

        $(function () {

            $("#hijri-date-input").hijriDatePicker();
            $("#hijri-date-input2").hijriDatePicker();

        });

    </script>       



<div class="form-group col-lg-3">
<label>الموظف المتابع<font color=red>*</font></label>
<select  size="1" name="invoice_emp"   required    style="width: 100%;"  class="form-control input-sm select2">
<option></option>
<?php
include ("conn.php");
$query = "select * from user where acount_type!='5'";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
?>
<option value="<?php echo $row['ID']; ?>" ><?php echo $row['name']; ?></option>
<?php } } ?>
</select></div> 




<div class="form-group col-lg-6">
<label>اسم الخصم<font color=red>*</font></label>
<input  name="T1"    size="20"   required="required"   class="form-control input-sm"  >
<input   type=hidden name="customer_ID"    size="20" value='<?php echo $customer_ID1; ?>'   required="required"   class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>هاتف الخصم<font color=red>*</font></label>
<input  name="T2"    size="20"   required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>جنسية الخصم<font color=red>*</font></label>
<select  size="1" name="T3"   required    style="width: 100%;"  class="form-control input-sm select2">
<option></option>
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
</select></div>


<div class="form-group col-lg-6">
<label>نوع العميل<font color=red>*</font></label>
<select  size="1" name="T4"   required    style="width: 100%;"  class="form-control input-sm select2">
<option></option>
<?php
include ("conn.php");
$query = "select * from category";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
?>
<option ><?php echo $row['name']; ?></option>
<?php } } ?>
</select></div> 


<div class="form-group col-lg-6">
<label>عنوان الخصم<font color=red>*</font></label>
<input  name="T5"    size="20"   required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>ممثل الخصم<font color=red>*</font></label>
<input  name="T6"    size="20"   required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>رقم هاتف ممثل الخصم <font color=red>*</font></label>
<input  name="T7"    size="20"   required="required"   class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>نوع القضية<font color=red>*</font></label>
<input  name="T8"    size="20"   required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>رقم القضية<font color=red>*</font></label>
<input  name="T9"    size="20"   required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>محامي القضية<font color=red>*</font></label>
<input  name="T10"    size="20"   required="required"   class="form-control input-sm"  >
</div>



<div class="form-group col-lg-6">
<label>جهة القضية<font color=red>*</font></label>
<input  name="T11"    size="20"   required="required"   class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>الدائرة المختصة<font color=red>*</font></label>
<input  name="T12"    size="20"   required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>عنوان الدعوى<font color=red>*</font></label>
<input  name="T13"    size="20"   required="required"   class="form-control input-sm"  >
</div>



<div class="form-group col-lg-6">
<label>مبلغ العقد المتفق علية مع الضريبة ان وجد<font color=red>*</font></label>
<input  name="T14"    size="20"   required="required"   class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>هل يوجد سند الامر<font color=red>*</font></label>
<select  size="1" name="T16"   required    style="width: 100%;"  class="form-control input-sm select2">
<option></option>
<option value="1">نعم</option>
<option value="2">لا</option>
</select>
</div>

<div class="form-group col-lg-6">
<label>حالة العقد/القضية<font color=red>*</font></label>
<select  size="1" name="T17"   required    style="width: 100%;"  class="form-control input-sm select2">

 


<option></option>
<option value="1">مغلق</option>
<option value="0">ساري</option>
</select>
</div>


<div class="form-group col-lg-12">
<label>تفاصيل القضية او العقد <font color=red></font></label>
<textarea  name="T15"         class="form-control input-sm"  ></textarea>
</div>

                     
                </div>                    
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء العقد</button>
                    <input type="submit" class="btn btn-success " value="انشاء وحفظ العقد" name="add">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>

 
<?php
include ("conn.php");
$customer_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['customer_ID']), ENT_QUOTES, "utf-8"));
$query = "select * from  invoice  where customer_ID='$customer_ID1'  order by invoice_ID DESC";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?>        
<table id='example12'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">رقم العقد</th>
                        <th align="right"><p align="center">تاريخ العقد</th>
                        <th align="right"><p align="center">نوع القضية</th>
                        <th align="right"><p align="center">رقم القضية</th>
                        <th align="right"><p align="center">جهة القضية </th>
 
 
                        <th align="right"><p align="center">الدائرة المختصة</th>
 
 
                        <th align="right"><p align="center">الموظف</th>
 
 
                        <th align="right"><p align="center">المبلغ</th>
 
 
                        <th align="right"><p align="center">المتبقي</th>
 
 
                        <th align="right"><p align="center">حالة العقد</th>
 
 
                        <th align="right" width=2><p align="center">ملخص_العقد</th>
 
 
                        <th align="right" width=2><p align="center">الملاحظات</th>
 
 
                        <th align="right" width=2><p align="center">المواعيد</th>
 
 
                        <th align="right" width=2><p align="center">المالية</th>
 
 
                        <th align="right" ><p align="center">المرفقات</th>
 
 
                        <th align="right" ><p align="center">تعديل</th>
 
 
                        <th align="right" ><p align="center">حذف</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php

while($row=mysqli_fetch_array($result))
{
?>
 <tr>
                        <form method="POST" action="">
                        <td align="right"><p align="center"><?php echo $row['invoice_ID']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['invoice_date']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['case_type']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['Case_number']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['case_side']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['relevant_department']; ?></td>
                        <td align="right"><i><font color=red>
                        
                        <?php $query21 = "select * from user where ID='$row[invoice_emp]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['name'];
}
 ?></font></i></td>
                        <td align="right"><p align="center"><?php echo ($row['Contract_amount']); ?></td>
                        <td align="right"><p align="center"><b><font color=red>
<?php $query21 = "select sum(amount) as total from payments where invoice_ID='$row[invoice_ID]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo   $row['Contract_amount']-$row21['total'];
}
 ?></b></font></td>

 <td align="right"><p align="center"><font color=green><?php if($row['Approval']==0) echo 'ساري'; ?></font><font color=blue><?php if($row['Approval']==1) echo 'مغلق'; ?></font></td>

 <td align="right"><p align="center">
 <a href="print.php?invoice_ID=<?php echo $row['invoice_ID']; ?>"  class="btn btn-Success  btn-sm   " target=_blank><i class="fa fa-print "></i>.   </a>

</td>

  <td align="right"><p align="center"> 
<a href="sticky.php?invoice_ID=<?php echo $row['invoice_ID']; ?>"  class="btn btn-default btn-sm   "  ><i class="fa fa-sticky-note-o"></i>
<?php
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
<?php
$query1 = "select count(*) as co from  appointments where invoice_ID='$row[invoice_ID]'";
$result1 = mysqli_query($conn,$query1);
while($row1=mysqli_fetch_array($result1))
{
echo $row1['co'];
}
?>   </a></td>

<td align="center" width=2><p align="center">
<a href="money.php?invoice_ID=<?php echo $row['invoice_ID']; ?>"  class="btn btn-Warning btn-sm   "  ><i class="fa fa-money"></i>   
<?php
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
<?php
$query1 = "select count(*) as co from  contract_attachments where invoice_ID='$row[invoice_ID]'";
$result1 = mysqli_query($conn,$query1);
while($row1=mysqli_fetch_array($result1))
{
echo $row1['co'];
}
?>   </a>

</td>

<td align="center" width=2><p align="center">
<a href="" data-id="<?php echo $row['invoice_ID']; ?>" data-target="#myModa_Edit<?php echo $row['invoice_ID']; ?>" data-toggle="modal" class="btn btn-info btn-sm   "><i class="fa fa-pencil"></i>. </a>
</td>
<td align="center" width=2>

<a href="" data-id="<?php echo $row['invoice_ID']; ?>"  data-target="#myModa_Delete<?php echo $row['invoice_ID']; ?>" data-toggle="modal" class="btn btn-danger btn-sm  "><i class="fa fa-trash-o "></i>.</a>
</td>
                      	</form>
                      </tr>
                     



                      <div class="example-modal">
            <div class="modal" id="myModa_Delete<?php echo $row['invoice_ID']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
               <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">حذف بيانات العقد رقم : <?php echo $row['invoice_ID']; ?></font><font size="5"></font></b>
					<input  type=hidden name="idd2"   size="20"   value="<?php echo $row['invoice_ID']; ?>" required="required"   class="form-control"  >

                  </div>
                  <div class="modal-body">
                  
<div class="row">
<div class="form-group col-lg-12">
<b><label>هل تريد حقًا حذف هذه بيانات الفاتورة ؟</label></b>
<input  type=hidden type="text" name="id" id="bookId" value=""/>
</div>
</div>                    
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
<?php if($_SESSION['acount_type']==1) { ?><input type="submit" class="btn btn-danger"  value="حذف" name="delete2"><?php } else { ?>
لا يوجد صلاحية الحذف
<?php } ?>
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
          
          
          <div class="example-modal">
            <div class="modal" id="myModa_Edit<?php echo $row['invoice_ID']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">                <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">تعديل بيانات العقد رقم: <?php echo $row['invoice_ID']; ?></font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
 
 					<input  type=hidden name="iddd2"   size="20"   value="<?php echo $row['invoice_ID']; ?>" required="required"   class="form-control"  >

                  

<div class="row">
 
<div class="form-group col-lg-6">
<label>مسلسل</label> : 
<?php echo $row['invoice_ID']; ?>
</div>



<div class="form-group col-lg-6">
<label>تاريخ </label> <?php echo $row['invoice_date']; ?>
</div>

<div class="form-group col-lg-3">
<label>رقم العقد<font color=red>*</font></label>
<input  name="contract_number"    size="20"   required="required"   value="<?php echo $row['contract_number']; ?>"  class="form-control input-sm"  >
</div>


<div class="form-group col-lg-3">
<label>رقم الوكالة<font color=red>*</font></label>
<input  name="Agency_number"     value="<?php echo $row['Agency_number']; ?>"  size="20"   required="required"   class="form-control input-sm"  >
</div>



<div class="form-group col-lg-3">
<label>تاريخ العقد<font color=red>*</font></label>
<input  name="contract_date"    size="20"   value="<?php echo $row['contract_date']; ?>"  required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-3">
<label>الموظف المتابع<font color=red>*</font></label>
<select  size="1" name="invoice_emp"   required    style="width: 100%;"  class="form-control input-sm select2">

<?php
$query1 = "select * from user where ID='$row[invoice_emp]' ";
$result1 = mysqli_query($conn,$query1);
$rows1 = mysqli_num_rows($result1 );
if($rows1 > 0 )
{
while($row1=mysqli_fetch_array($result1))
{
?>
<option value="<?php echo $row1['ID']; ?>" ><?php echo $row1['name']; ?></option>
<?php } } ?>


<option></option>
<?php
$query1 = "select * from user where acount_type!='5'";
$result1 = mysqli_query($conn,$query1);
$rows1 = mysqli_num_rows($result1 );
if($rows1 > 0 )
{
while($row1=mysqli_fetch_array($result1))
{
?>
<option value="<?php echo $row1['ID']; ?>" ><?php echo $row1['name']; ?></option>
<?php } } ?>
</select></div> 


      


<div class="form-group col-lg-6">
<label>اسم الخصم<font color=red>*</font></label>
<input  name="T1"    size="20"   required="required"  value="<?php echo $row['Opponent_Name']; ?>" class="form-control input-sm"  >
 
</div>

<div class="form-group col-lg-6">
<label>هاتف الخصم<font color=red>*</font></label>
<input  name="T2"    size="20"   required="required"  value="<?php echo $row['Opponent_phone']; ?>" class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>جنسية الخصم<font color=red>*</font></label>
<select  size="1" name="T3"   required    style="width: 100%;"  class="form-control input-sm select2">
<option><?php echo $row['Opponent_nationality']; ?></option>
<option></option>
<?php
include ("conn.php");
$query4 = "select * from nationality order by code";
$result4 = mysqli_query($conn,$query4);
$rows4 = mysqli_num_rows($result4 );
if($rows4 > 0 )
{
while($row4=mysqli_fetch_array($result4))
{
?>
<option value="<?php echo $row4['Nationality_ar']; ?>"><?php echo $row4['code']; ?> - <?php echo $row4['Nationality_ar']; ?></option>
<?php } } ?>
</select></div>


<div class="form-group col-lg-6">
<label>نوع العميل<font color=red>*</font></label>
<select  size="1" name="T4"   required    style="width: 100%;"  class="form-control input-sm select2">
<option><?php echo $row['client_type']; ?></option>
<option></option>
<?php
$query4 = "select * from category";
$result4 = mysqli_query($conn,$query4);
$rows4 = mysqli_num_rows($result4 );
if($rows4 > 0 )
{
while($row4=mysqli_fetch_array($result4))
{
?>
<option ><?php echo $row4['name']; ?></option>
<?php } } ?>
</select></div> 


<div class="form-group col-lg-6">
<label>عنوان الخصم<font color=red>*</font></label>
<input  name="T5"   value="<?php echo $row['Opponent_address']; ?>" size="20"   required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>ممثل الخصم<font color=red>*</font></label>
<input  name="T6"    size="20"  value="<?php echo $row['Opponent_representative']; ?>" required="required"   class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>رقم هاتف ممثل الخصم <font color=red>*</font></label>
<input  name="T7"    size="20"   value="<?php echo $row['phone_number']; ?>" required="required"   class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>نوع القضية<font color=red>*</font></label>
<input  name="T8"    size="20"   required="required"  value="<?php echo $row['case_type']; ?>" class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>رقم القضية<font color=red>*</font></label>
<input  name="T9"    size="20"   required="required" value="<?php echo $row['Case_number']; ?>"  class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>محامي القضية<font color=red>*</font></label>
<input  name="T10"    size="20"   required="required"  value="<?php echo $row['case_lawyer']; ?>" class="form-control input-sm"  >
</div>



<div class="form-group col-lg-6">
<label>جهة القضية<font color=red>*</font></label>
<input  name="T11"    size="20"   required="required" value="<?php echo $row['case_side']; ?>"  class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>الدائرة المختصة<font color=red>*</font></label>
<input  name="T12"    size="20"   required="required" value="<?php echo $row['relevant_department']; ?>"  class="form-control input-sm"  >
</div>


<div class="form-group col-lg-6">
<label>عنوان الدعوى<font color=red>*</font></label>
<input  name="T13"    size="20"   required="required"  value="<?php echo $row['title_lawsuit']; ?>" class="form-control input-sm"  >
</div>



<div class="form-group col-lg-6">
<label>مبلغ العقد المتفق علية مع الضريبة ان وجد<font color=red>*</font></label>
<input  name="T14"    size="20"   required="required" value="<?php echo $row['Contract_amount']; ?>"  class="form-control input-sm"  >
</div>

<div class="form-group col-lg-6">
<label>هل يوجد سند الامر<font color=red>*</font></label>
<select  size="1" name="T16"   required    style="width: 100%;"  class="form-control input-sm select2">

<?php if($row['promissory_note']==1) { ?><option value="1">نعم</option><?php } ?>
<?php if($row['promissory_note']==2) { ?><option value="2">لا</option><?php } ?>


<option></option>
<option value="1">نعم</option>
<option value="2">لا</option>
</select>
</div>

<div class="form-group col-lg-6">
<label>حالة العقد/القضية<font color=red>*</font></label>
<select  size="1" name="T17"   required    style="width: 100%;"  class="form-control input-sm select2">

<?php if($row['Approval']==1) { ?><option value="1">مغلق</option><?php } ?>
<?php if($row['Approval']==0) { ?><option value="0">ساري</option><?php } ?>


<option></option>
<option value="1">مغلق</option>
<option value="0">ساري</option>
</select>
</div>




<div class="form-group col-lg-12">
<label>تفاصيل القضية او العقد <font color=red></font></label>
<textarea  name="T15"         class="form-control input-sm"  ><?php echo $row['Case_details']; ?></textarea>
</div>
                   
 
                     
                     
                </div>                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
                    <input type="submit" class="btn btn-success " value="حفظ التتغيرات" name="edit1">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
          
          
          
          
          
          
          
         

<?php 
}
 
?>
                    </tbody>
                     
                  </table> 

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
 $T15 = mysqli_real_escape_string($conn,$_POST['T15']); 
 $T16 = mysqli_real_escape_string($conn,$_POST['T16']); 
 $T17 = mysqli_real_escape_string($conn,$_POST['T17']); 
 $invoice_emp= mysqli_real_escape_string($conn,$_POST['invoice_emp']); 

 $contract_number= mysqli_real_escape_string($conn,$_POST['contract_number']); 
 $contract_date= mysqli_real_escape_string($conn,$_POST['contract_date']); 
 $Agency_number= mysqli_real_escape_string($conn,$_POST['Agency_number']); 
 
 
 $sql="insert into  invoice set invoice_emp='$invoice_emp',Agency_number='$Agency_number',contract_date='$contract_date',contract_number='$contract_number',customer_ID='$customer_ID',Opponent_Name='$T1',Opponent_phone='$T2',Opponent_nationality='$T3',client_type='$T4',Opponent_address='$T5',Opponent_representative='$T6',phone_number='$T7',case_type='$T8',Case_number='$T9',case_lawyer='$T10',
 case_side='$T11',relevant_department='$T12',title_lawsuit='$T13',Contract_amount='$T14',Case_details='$T15',promissory_note='$T16',Approval='$T17',invoice_date='$date',date='$synch_timestamp',user_ID='$_SESSION[user_ID]'";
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
 $T15 = mysqli_real_escape_string($conn,$_POST['T15']); 
 $iddd = mysqli_real_escape_string($conn,$_POST['iddd']); 
 $branches= mysqli_real_escape_string($conn,$_POST['branches']); 
 

$sql="update 	customer set ID_Number='$T1',customer_name='$T2',customer_mobile='$T3',customer_Nationality='$T4',customer_Date_Birth='$T5',customer_Occupation='$T6'
 ,customer_address='$T7',customer_mail='$T8',insurance_class='$T9',Insurance_Expiry='$T10',customer_sex='$T11',
 Workplace='$T12',weight='$T13',height='$T14',date='$synch_timestamp',user_ID='$_SESSION[user_ID]',Branches='$branches' where customer_ID='$iddd'";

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



 $sql="update user set name='$T2',username='$T1',acount_type='5',mobile='$T3',email='$T8',Branches='1',Activation=1,stop=0 where ID='$iddd'";
if(mysqli_query($conn,$sql))
{
}



}

elseif(isset($_POST['delete'])) {
 $idd = mysqli_real_escape_string($conn,$_POST['idd']); 

$sql="delete from 	customer  where customer_ID='$idd'";
if(mysqli_query($conn,$sql))
{
 
echo '<script>
function myFunction() {
document.getElementById("snackbar3").style.visibility = "hidden";
}
 document.getElementById("snackbar3").style.visibility = "visible";
 window.setTimeout("hideMsg()", 2000); </script>';
?><meta http-equiv="refresh" content="1;url=customer.php"><?php
}

$sql="delete from 	user  where ID='$idd'";
if(mysqli_query($conn,$sql))
{
}


}


elseif(isset($_POST['delete2'])) {
 $idd2 = mysqli_real_escape_string($conn,$_POST['idd2']); 

$sql="delete from 	invoice where invoice_ID='$idd2'";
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

$sql="delete from 	invoice_items where invoice_ID='$idd2'";
if(mysqli_query($conn,$sql))
{
}

}



elseif(isset($_POST['edit1'])) {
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
 $T15 = mysqli_real_escape_string($conn,$_POST['T15']); 
 $T16 = mysqli_real_escape_string($conn,$_POST['T16']); 
 $T17 = mysqli_real_escape_string($conn,$_POST['T17']); 
 $iddd2 = mysqli_real_escape_string($conn,$_POST['iddd2']); 
  $Discount=mysqli_real_escape_string($conn,$_POST['Discount']); 
  $com=mysqli_real_escape_string($conn,$_POST['com']); 
  $contract_number= mysqli_real_escape_string($conn,$_POST['contract_number']); 
 $contract_date= mysqli_real_escape_string($conn,$_POST['contract_date']); 
$Agency_number=mysqli_real_escape_string($conn,$_POST['Agency_number']); 

  $invoice_emp=mysqli_real_escape_string($conn,$_POST['invoice_emp']); 



 $sql="update   invoice set  invoice_emp='$invoice_emp',Agency_number='$Agency_number',contract_date='$contract_date',contract_number='$contract_number',Opponent_Name='$T1',Opponent_phone='$T2',Opponent_nationality='$T3',client_type='$T4',Opponent_address='$T5',Opponent_representative='$T6',phone_number='$T7',case_type='$T8',Case_number='$T9',case_lawyer='$T10',
 case_side='$T11',relevant_department='$T12',title_lawsuit='$T13',Contract_amount='$T14',Case_details='$T15',
 invoice_date='$date',date='$synch_timestamp',user_ID='$_SESSION[user_ID]',promissory_note='$T16',Approval='$T17'  where  invoice_ID='$iddd2'";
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

?>