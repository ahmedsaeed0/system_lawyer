<?php
$siteurl="kashef-sa.net"; //رابط الموقع
$sitename="kashef-sa.net";    //إسم الموقع
$webmaster_email="info@kashef-sa.net"; //بريد ادارة الموقع
?><?php
error_reporting(0);
include('session.php'); 
include('font.php'); 
include ("conn.php");
 
?>





<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>ملخص عقد العميل 


 رقم <?php echo $_GET['invoice_ID']; ?></title><meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="favicon.ico"/>
<script type="text/javascript">
function framePrint(whichFrame){
parent[whichFrame].focus();
parent[whichFrame].print();
}
</script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

 
<script type="text/javascript" src="jquery.js"></script>
 



</head>
<body class="skin-blue">
<div class="wrapper">      
<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<div class="content-wrapper">


 <?php
$invoice_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['invoice_ID']), ENT_QUOTES, "utf-8")); 
$result=mysqli_query($conn,"select * from invoice,customer  where invoice_ID='$invoice_ID1' and   customer.customer_ID=invoice.customer_ID      ");
while($row=mysqli_fetch_array($result))
{
 
?>


<section class="content-header" dir=rtl>
<h1><small> ملخص عقد العميل <?php echo $row['customer_name'];  ?>
 رقم <?php echo $_GET['invoice_ID']; ?></small></h1>
</section>

 



 
 


<section class="content" dir=rtl>  <img src="header1.jpg" width="100%">        

<div class="box box-success ">
<div class="box-body">



<div class="row">

          
<div class="form-group col-xs-12">

 <h1><small>بيانات العميل</small></h1>
</div>

 

 
<div class="form-group col-xs-6">
<label>رقم الهوية / جواز السفر <font color=red>*</font></label>
: <?php echo $row['ID_Number']; ?>
</div>



<div class="form-group col-xs-6">
<label>العميل<font color=red>*</font></label>
 :<?php echo $row['customer_name']; ?>
</div>

 

<div class="form-group col-xs-6">
<label>الجوال <font color=red>*</font></label>
:<?php echo $row['customer_mobile']; ?>
</div>

                  
<div class="form-group col-xs-6">
<label> الجنسية<font color=red>*</font></label>
: <?php echo $row['customer_Nationality']; ?>
</div>

<div class="form-group col-xs-6">
<label>الجنس<font color=red>*</font></label>
:<?php echo $row['customer_sex']; ?>
</div>

                   
<div class="form-group col-xs-6">
<label>العمر</label>
:<?php echo $row['customer_Date_Birth']; ?>
</div>
 
<div class="form-group col-xs-6">
<label>المهنة / الوظيفة</label>
:<?php echo $row['customer_Occupation']; ?>
</div>

<div class="form-group col-xs-6">
<label>مكان العمل</label>
:<?php echo $row['Workplace']; ?>
</div>


<div class="form-group col-xs-6">
<label>العنوان</label>
:<?php echo $row['customer_address']; ?>
</div>



<div class="form-group col-xs-6">
<label>البريد الالكتروني  </label>
:<?php echo $row['customer_mail']; ?>
</div>

 
 
 </div>                 

                
                  
 
 
 

 
  

 
                  

                 
                  </div>
</div>

<div class="box box-success">
<div class="box-body">




 <div class="row">
         
          
<div class="form-group col-xs-12">

 <h1><small>بيانات العقد</small></h1>
</div>
 
<div class="form-group col-xs-6">
<label>مسلسل</label> : 
<?php echo $row['invoice_ID']; ?>
</div>



<div class="form-group col-xs-6">
<label>تاريخ </label> <?php echo $row['invoice_date']; ?>
</div>


<div class="form-group col-xs-3">
<label>رقم العقد</label> <?php echo $row['contract_number']; ?> 
</div>

<div class="form-group col-xs-3">
<label>تاريخ العقد</label> <?php echo $row['contract_date']; ?> 
</div>

<div class="form-group col-xs-6">
<label>رقم الوكالة</label> <?php echo $row['Agency_number']; ?> 
</div>



<div class="form-group col-xs-6">
<label>اسم الخصم<font color=red>*</font></label>
:<?php echo $row['Opponent_Name']; ?>
 
</div>

<div class="form-group col-xs-6">
<label>هاتف الخصم<font color=red>*</font></label>
:<?php echo $row['Opponent_phone']; ?>
</div>


<div class="form-group col-xs-6">
<label>جنسية الخصم<font color=red>*</font></label>
:<?php echo $row['Opponent_nationality']; ?></div>


<div class="form-group col-xs-6">
<label>نوع العميل<font color=red>*</font></label>
:<?php echo $row['client_type']; ?></div> 


<div class="form-group col-xs-6">
<label>عنوان الخصم<font color=red>*</font></label>
:<?php echo $row['Opponent_address']; ?>
</div>


<div class="form-group col-xs-6">
<label>ممثل الخصم<font color=red>*</font></label>
:<?php echo $row['Opponent_representative']; ?>
</div>


<div class="form-group col-xs-6">
<label>رقم هاتف ممثل الخصم <font color=red>*</font></label>
:<?php echo $row['phone_number']; ?>
</div>

<div class="form-group col-xs-6">
<label>نوع القضية<font color=red>*</font></label>
:<?php echo $row['case_type']; ?>
</div>


<div class="form-group col-xs-6">
<label>رقم القضية<font color=red>*</font></label>
:<?php echo $row['Case_number']; ?>
</div>


<div class="form-group col-xs-6">
<label>محامي القضية<font color=red>*</font></label>
:<?php echo $row['case_lawyer']; ?>
</div>



<div class="form-group col-xs-6">
<label>جهة القضية<font color=red>*</font></label>
:<?php echo $row['case_side']; ?>
</div>

<div class="form-group col-xs-6">
<label>الدائرة المختصة<font color=red>*</font></label>
:<?php echo $row['relevant_department']; ?>
</div>


<div class="form-group col-xs-6">
<label>عنوان الدعوى<font color=red>*</font></label>
:<?php echo $row['title_lawsuit']; ?>
</div>



<div class="form-group col-xs-6">
<label>مبلغ العقد المتفق علية مع الضريبة ان وجد<font color=red>*</font></label>
:<?php echo $row['Contract_amount']; ?>
</div>

<div class="form-group col-xs-6">
<label>هل يوجد سند الامر<font color=red>*</font></label>
:
<?php if($row['promissory_note']==1) { ?>نعم<?php } ?>
<?php if($row['promissory_note']==2) { ?>لا<?php } ?>

</div>


<div class="form-group col-xs-6">
<label>حالة العقد      <font color=red>*</font></label>
:
<b><i><font color=green><?php if($row['Approval']==0) echo 'ساري'; ?></font><font color=blue><?php if($row['Approval']==1) echo 'مغلق'; ?></font></i></b>
</div>



<div class="form-group col-xs-12">
<label>تفاصيل القضية او العقد <font color=red></font></label>
:<?php echo $row['Case_details']; ?>
</div>
                   
 
                     
 </div>
</div>
                    
</div>


<?php
$invoice_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['invoice_ID']), ENT_QUOTES, "utf-8"));

include ("conn.php");
$customer_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['customer_ID']), ENT_QUOTES, "utf-8"));
$query6 = "select * from  contract_attachments where invoice_ID='$invoice_ID1'   ";
$result6 = mysqli_query($conn,$query6);
$rows6 = mysqli_num_rows($result6 );
if($rows6 > 0 )
{

?>

<div class="box box-success">
<div class="box-body">
 
 <div class="row">
         
<div class="form-group col-xs-12">

 <h1><small>مرفقات العقد</small></h1>
</div></div>

 
 
<table id='example12'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">اسم / وصف المرفق</th>
                        <th align="right"><p align="center">المرفق</th>
 
 
                      </tr>
                    </thead>
                    <tbody>
                     <?php

while($row6=mysqli_fetch_array($result6))
{
?>
 <tr>
                        <form method="POST" action="">
                        <td align="right"><p align="center"><?php echo $row6['attachments_title']; ?></td>
                        <td align="right"><p align="center"><a  target=_blank href="attachment/<?php echo $row6['attachments_file']; ?>"  class="  btn-sm  noprint "  ><i class="fa fa-paperclip"></i> </a>
</td>

                      	</form>
                      </tr>
                     



 
          
          
          
          
         

<?php 
}
 
?>
                    </tbody>
                     
                  </table>


 
</div>
                    
</div>
<?php } ?>





<?php
$invoice_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['invoice_ID']), ENT_QUOTES, "utf-8"));

include ("conn.php");
$customer_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['customer_ID']), ENT_QUOTES, "utf-8"));
$query = "select * from  payments where invoice_ID='$invoice_ID1'  order by invoice_ID DESC";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?> 
<div class="box box-success">
<div class="box-body">
<div class="form-group col-xs-12">
<div class="row">
<h1><small>المالية وسندات القيض</small></h1>
</div>
</div>
       
<table id='example12'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">رقم السند</th>
                        <th align="right"><p align="center">تاريخ السند</th>
                        <th align="right"><p align="center">المبلغ</th>
                        <th align="right"><p align="center">ملاحظات</th>
 
 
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
                        <td align="right"><p align="center"><?php echo $row['amount']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['Details']; ?></td>

                      	</form>
                      </tr>
                     



                      
          
         

<?php 
}
 
?>
                    </tbody>
                     
                  </table> 

</div>
                    
</div>
<?php } ?>



<?php
$invoice_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['invoice_ID']), ENT_QUOTES, "utf-8"));

include ("conn.php");
 
$query = "select * from  contract_notes where invoice_ID='$invoice_ID1'   ";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?><div class="box box-success">
<div class="box-body">
<div class="form-group col-xs-12">
<div class="row">

 <h1><small>التعليقات والملاحظات</small></h1>
</div>
</div>
 
        
<table id='example12'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">التعليقات والملاحظات</th>
                        <th align="right"><p align="center">المرفق    </th>
                        
                        <th align="right"><p align="center">اظهار للعميل</th>
 
 
                        <th align="right"><p align="center">المستخدم </th> 
 
 
                      </tr>
                    </thead>
                    <tbody>
                     <?php

while($row=mysqli_fetch_array($result))
{
?>
 <tr>
                        <form method="POST" action="">
                        <td align="right"><p align="center"><?php echo $row['notes_title']; ?></td>
                        <td align="right"><p align="center"><a  target=_blank href="attachment/<?php echo $row6['notes_file']; ?>"  class="  btn-sm  noprint "  ><i class="fa fa-paperclip"></i> </a>
                        <td align="right"><p align="center">
                        <?php if($row['show_client']==0) { ?><font color=red><i class="fa fa-times fa-2x"></i></font><?php } ?> 
                        <?php if($row['show_client']==1) { ?><font color=green><i class="fa fa-check fa-2x"></i></font><?php } ?> 
                        
                        
                        </td>
<td align="right"><p align="center"><?php $query21 = "select * from user where ID='$row[user_ID]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['name'];
}
?></td> 
 
 
 
                      	</form>
                      </tr>
                     



 
          
          
          
         

<?php 
}
 
?>
                    </tbody>
                     
                  </table> 

                 </div>
                    
</div>
 <?php } ?>


<?php
$invoice_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['invoice_ID']), ENT_QUOTES, "utf-8"));

include ("conn.php");
 
$query = "select * from  appointments  where invoice_ID='$invoice_ID1'   ";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?>

<div class="box box-success">
<div class="box-body">
<div class="form-group col-xs-12">
<div class="row">

 <h1><small>مواعيد الجلسات</small></h1>
</div>
</div>
 
        
<table id='example12'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">رابط الجلسة</th>
                        <th align="right"><p align="center">تاريخ الجلسة ميلادي </th>
                        <th align="right"><p align="center">تاريخ الجلسة هجري </th> 
                        <th align="right"><p align="center">وقت الجلسة </th> 
                        <th align="right">الملاحظات</th>
 
                      </tr>
                    </thead>
                    <tbody>
                     <?php

while($row=mysqli_fetch_array($result))
{
?>
 <tr>
                        <td align="right"><p align="center">
                        <a href="<?php echo $row['notes_title']; ?>"   class="  btn-sm  noprint " ><i class="fa fa-paperclip"></i> </a>
                        </td>
                        <td align="right"><p align="center"><?php echo $row['session_date']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['session_date_ar']; ?></td>
 
                        <td align="right"><p align="center"><?php echo $row['session_time']; ?></td>
 
                        <td align="right"><p align="center"><?php echo $row['notes_title']; ?></td>
 
 
 
                      	</form>
                      </tr>
                     



 
          
          
          
         

<?php 
}
 
?>
                    </tbody>
                     
                  </table> 

                 </div>
                    
</div><?php } ?>



</section>
<?php
}

?>

</div><!-- /.content-wrapper -->
    </div><!-- ./wrapper -->
  </body>
</html>