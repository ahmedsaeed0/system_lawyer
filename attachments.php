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
<title>مرفقات العقد</title>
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
<h1><small> مرفقات العقد    </small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-body">




          
          

 
<?
$invoice_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['invoice_ID']), ENT_QUOTES, "utf-8"));

include ("conn.php");
$customer_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['customer_ID']), ENT_QUOTES, "utf-8"));
$query = "select * from  invoice,customer  where invoice_ID='$invoice_ID1' and  customer.customer_ID=invoice.customer_ID     order by invoice_ID DESC";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?>        
<table id='example122'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">العميل  </th>
                        <th align="right"><p align="center">رقم العقد</th>
                        <th align="right"><p align="center">تاريخ العقد</th>
                        <th align="right"><p align="center">نوع القضية</th>
                        <th align="right"><p align="center">رقم القضية</th>
 
 
                        <th align="right"><p align="center">مبلغ العقد</th>
 
 
                        <th align="right"><p align="center">الضريبة</th>
 
 
                        <th align="right"><p align="center">اجمالي المبلغ</th>
 
 
                        <th align="right"><p align="center">المتبقي</th>
 
 
                        <th align="right" width=2><p align="center">ملخص_العقد</th>
 
 
                      </tr>
                    </thead>
                    <tbody>
                     <?php

while($row=mysqli_fetch_array($result))
{
?>
 <tr>
                        <form method="POST" action="">
                        <td align="right"><p align="center"><?php echo $customer_name=$row['customer_name']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['invoice_ID']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['invoice_date']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['case_type']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['Case_number']; ?></td>
                        <td align="right"><p align="center"><?php echo round($row['Contract_amount']/1.15); ?></td>
                        <td align="right"><p align="center"><?php echo round($row['Contract_amount']-($row['Contract_amount']/1.15)); ?></td>
                        <td align="right"><p align="center"><?php echo ($row['Contract_amount']); ?></td>
                        <td align="right"><p align="center"><b><font color=red>
<?php $query21 = "select sum(amount) as total from payments where invoice_ID='$row[invoice_ID]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo   $row['Contract_amount']-$row21['total'];
}
 ?></b></font></td>

 <td align="right"><p align="center">
 <a href="print.php?invoice_ID=<?php echo $row['invoice_ID']; ?>"  class="btn btn-Success  btn-sm   " target=_blank><i class="fa fa-print"></i>   </a>

</td>

                      	</form>
                      </tr>
                     


 
          
          
          
          
          
         

<?php 
}
 
?>
                    </tbody>
                     
                  </table> 

                  <? } ?>

                  
                
                  <br>
 
<br><p style="text-align: left"> <a href="" class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> اضافة مرفق جديد</a></p>
<div class="example-modal">
            <div class="modal" id="myModal" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                   <form action="" method="post" role="form"  enctype="multipart/form-data">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5"> اضافة مرفق جديد</font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
                  
 <div class="row">
 
 



 

<div class="form-group col-lg-12">
<label>اسم / وصف المرفق<font color=red>*</font></label>
<input  name="T1"      size="20"   required="required"   class="form-control input-sm"  >
</div>

 <div class="form-group col-lg-6">
<label>إرفاق ملف<font color="#FF0000">*</font></label><br>
 
<div class="btn btn-default btn-file">
<i class="fa fa-file-pdf-o    fa-3x btn-icon"></i>  
<input type="file" name="myFile1"     required="required"     accept="application/pdf , image/*"          >
 
</div>

</div>


 

                     
                </div>                    
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء المرفق</button>
                    <input type="submit" class="btn btn-success " value="حفظ المرفق" name="add">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>

 
<?
$invoice_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['invoice_ID']), ENT_QUOTES, "utf-8"));

include ("conn.php");
$customer_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['customer_ID']), ENT_QUOTES, "utf-8"));
$query = "select * from  contract_attachments where invoice_ID='$invoice_ID1'   ";
 $result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
?>        
<table id='example12'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">اسم / وصف المرفق</th>
                        <th align="right"><p align="center">المرفق</th>
 
 
                        <th align="right"><p align="center">المستخدم </th>
                        <th align="right"><p align="center">تاريخ الحركة </th> 
 
 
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
                        <td align="right"><p align="center"><?php echo $row['attachments_title']; ?></td>
                        <td align="right"><p align="center"><a  download="<? echo $customer_name; ?>" target=_blank href="attachment/<?php echo $row['attachments_file']; ?>"  class="btn btn-primary btn-sm   "  ><i class="fa fa-paperclip"></i> استعراض   </a>
</td>

<td align="right"><p align="center"><?php $query21 = "select * from user where ID='$row[user_ID]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['name'];
}
 ?></td>
 <td align="right"><p align="center"><?php echo $row['date']; ?></td> 
 
 
 
<td align="center" width=2><p align="center">
<a href="" data-id="<?php echo $row['attachments_ID']; ?>" data-target="#myModa_Edit<?php echo $row['attachments_ID']; ?>" data-toggle="modal" class="btn btn-info btn-sm   "><i class="fa fa-pencil"></i> </a>
</td>
<td align="center" width=2>

<a href="" data-id="<?php echo $row['attachments_ID']; ?>"  data-target="#myModa_Delete<?php echo $row['attachments_ID']; ?>" data-toggle="modal" class="btn btn-danger btn-sm  "><i class="fa fa-trash-o "></i></a>
</td>
                      	</form>
                      </tr>
                     



                      <div class="example-modal">
            <div class="modal" id="myModa_Delete<?php echo $row['attachments_ID']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
               <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">حذف بيانات المرفق رقم : <?php echo $row['attachments_ID']; ?></font><font size="5"></font></b>
					<input  type=hidden name="idd2"   size="20"   value="<?php echo $row['attachments_ID']; ?>" required="required"   class="form-control"  >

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
<? if($_SESSION['acount_type']==1) { ?><input type="submit" class="btn btn-danger"  value="حذف" name="delete2"><? } else { ?>
لا يوجد صلاحية الحذف
<? } ?>
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
          
          
          <div class="example-modal">
            <div class="modal" id="myModa_Edit<?php echo $row['attachments_ID']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">                <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">تعديل بيانات المرفق رقم: <?php echo $row['attachments_ID']; ?></font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
 
 					<input  type=hidden name="iddd2"   size="20"   value="<?php echo $row['attachments_ID']; ?>" required="required"   class="form-control"  >

                  

<div class="row">
 
 


<div class="form-group col-lg-12">
<label>تاريخ السند</label> 
<input  name="T1"    size="20"   value="<?php echo $row['attachments_title']; ?>" required="required"   class="form-control input-sm"  > 
 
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

                  <? } ?>
                  

                 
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
 
   define("UPLOAD_DIR", "attachment/");
  
    if (!empty($_FILES["myFile1"])) {
    $myFile1 = $_FILES["myFile1"];
    $name1 = preg_replace("/[^A-Z0-9._-]/i", "_", $myFile1["name"]);
    $i = 0;
    $parts1 = pathinfo($name1);
    while (file_exists(UPLOAD_DIR . $name1)) {
        $i++;
        $name1 = $parts1["filename"] . "-" . $i . "." . $parts1["extension"];
    }
    $success1 = move_uploaded_file($myFile1["tmp_name"],UPLOAD_DIR . $name1);
}

 
 $sql="insert into  contract_attachments set invoice_ID='$invoice_ID',attachments_date=CURDATE(),attachments_title='$T1',attachments_file='$name1',date='$synch_timestamp',user_ID='$_SESSION[user_ID]'";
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


 

 


elseif(isset($_POST['delete2'])) {
 $idd2 = mysqli_real_escape_string($conn,$_POST['idd2']); 

$sql="delete from 	contract_attachments where attachments_ID='$idd2'";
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



elseif(isset($_POST['edit1'])) {
 $T1 = mysqli_real_escape_string($conn,$_POST['T1']);
 $T2 = mysqli_real_escape_string($conn,$_POST['T2']); 
 $T3 = mysqli_real_escape_string($conn,$_POST['T3']); 
 $T4 = mysqli_real_escape_string($conn,$_POST['T4']); 
 
 $iddd2 = mysqli_real_escape_string($conn,$_POST['iddd2']); 
 
 
 $sql="update     contract_attachments set  attachments_title='$T1',date='$synch_timestamp',user_ID='$_SESSION[user_ID]'  where  attachments_ID='$iddd2'";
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