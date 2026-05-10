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
<title>تسجيل المصروفات اليومية</title>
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
<h1><small>تسجيل المصروفات اليومية</small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-body">


<p style="text-align: left"> <a href="" class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i>  تسجيل مصروف جديد</a></p>

<div class="example-modal">
            <div class="modal" id="myModal" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                   <form action="" method="post" role="form"  enctype="multipart/form-data">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">اضافة جديد</font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
                  
<div class="row">


 

<div class="form-group col-lg-3">
<label>تاريخ الصرف </label>
<input  name="T1"   size="20"   type=date required="required"   class="form-control"  value="<?php echo date('Y-m-d'); ?>" >
</div> 

<div class="form-group col-lg-3">
<label>مبلغ الصرف </label>
<input  name="T2"   size="20"     required="required"   class="form-control"    >
</div> 

<div class="form-group col-lg-3">
<label> طريقة الصرف<font color=red>*</font></label>
<select  size="1" name="T5"   required    style="width: 100%;"  class="form-control input-sm select2">
<option></option>
<?php
$query2 = "select * from payments_type  ";
$result2 = mysqli_query($conn,$query2);
while($row2=mysqli_fetch_array($result2))
{
?>
<option><?php echo $row2['name']; ?></option>
<?php  } ?>
</select>
</div>

<div class="form-group col-lg-3">
<label> بند الصرف<font color=red>*</font></label>
<select  size="1" name="T3"   required    style="width: 100%;"  class="form-control input-sm select2">
<option></option>
<?php
$query2 = "select * from exchange_item";
$result2 = mysqli_query($conn,$query2);
while($row2=mysqli_fetch_array($result2))
{
?>
<option><?php echo $row2['name']; ?></option>
<?php  } ?>
</select>
</div>


<div class="form-group col-lg-12">
                      <label>الفرع</label>
 
 <select style="font-family: Arial"  size="1" name="branches"   required    class="form-control"  >
                      <option></option>
 

 
<?php 
$query = "select * from branches where Branches_ID in (select area_ID from user_area where user_ID='$_SESSION[user_ID]')  ";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
?>
<option value="<?php echo $row['Branches_ID']; ?>"><?php echo $row['Branches_name']; ?></option>
<?php } } ?>
</select>
</div>




<div class="form-group col-lg-12">
<label>  السيد/السادة   </label>
<input  name="T55"   size="20"     required="required"   class="form-control"    >
</div> 


<div class="form-group col-lg-10">
<label>تفاصيل الصرف<font color=red></font></label>
<textarea  name="T4"      required       class="form-control input-sm"  ></textarea>
</div>

<div class="form-group col-lg-2">
<label>إرفاق ملف<font color="#FF0000"></font></label><br>
 
<div class="btn btn-default btn-file">
<i class="fa fa-file-pdf-o    fa-3x btn-icon"></i>  
<input type="file" name="myFile1"          accept="application/pdf , image/*"          >
 
</div>

</div>



 
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
                    <input type="submit" class="btn btn-success " value="اضافة" name="add">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
          
          

          
<table  id='example2'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">#</th>
                        <th align="right"><p align="center">الفرع</th>
                        <th align="right"><p align="center">تاريخ الصرف</th>
                        <th align="right"><p align="center">مبلغ الصرف</th>
                        <th align="right"><p align="center">طريقة الصرف</th>
                        <th align="right"><p align="center">بند الصرف</th>
                        <th align="right"><p align="center">السيد/ السادة    </th>
                        <th align="right"><p align="center">التفاصيل</th>
                        <th align="right"><p align="center">المستخدم </th>
                        <th align="right"><p align="center">السند </th>
                        <th align="right" width=1><p align="center"></th>
                        <th align="right"  width=1>&nbsp;</th>
                        <th align="right"  width=1>&nbsp;</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php
include ("conn.php");
  $start_date=date('Y-m-01');
  $end_date=date('Y-m-d');
$query = "select * from expenses where exchange_date>='$start_date' and exchange_date<='$end_date'  and Branches in (select area_ID from user_area where user_ID='$_SESSION[user_ID]') order by  exchange_date DESC";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
?>
 <tr>
 
                        <td align="right"><p align="center"><?php echo $row['ID']; ?></td>
<td align="right"><p align="center">
<?php $query21 = "select * from branches where Branches_ID='$row[Branches]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['Branches_name'];
}
 ?></td>                        <td align="right"><p align="center"><?php echo $row['exchange_date']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['exchange_amount']; $all=$all+$row['exchange_amount']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['exchange_type']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['exchange_item']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['exchange_name']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['exchange_notes']; ?></td>
                        <td align="right"><p align="center"><?php $query21 = "select * from user where ID='$row[user_ID]'";
$result21 = mysqli_query($conn,$query21);
while($row21=mysqli_fetch_array($result21))
{
echo  $row21['name'];
}
 ?></td>
 
						
                        <td align="center">
                        <a href="print_sand.php?ID=<?php echo $row['ID']; ?>"    class="btn btn-success  btn-sm   " target=_blank><i class="fa fa-print "></i> </a></td>
 
						
                        <td align="center">
                        <a href="" data-id="<?php echo $row['ID']; ?>" data-target="#myModaEdit<?php echo $row['ID']; ?>" data-toggle="modal" class="btn btn-info btn-sm   "><i class="fa fa-pencil"></i> </a>
</td>
 
						
                        <td align="center">
                                                <a href="" data-id="<?php echo $row['ID']; ?>" data-target="#myModaDelete<?php echo $row['ID']; ?>" data-toggle="modal" class="btn btn-danger btn-sm  "><i class="fa fa-trash-o "></i></a>
</td>
                        <td align="center">
<?php if($row['attachments_file']!="-1.") { ?><a href="attachment/<?php echo $row['attachments_file']; ?>"    class="btn btn-Warning btn-sm   " target=_blank><i class="fa fa-paperclip "></i> </a><?php } ?>
</td>

 
                      </tr>
                      
 <div class="example-modal">
            <div class="modal" id="myModaEdit<?php echo $row['ID']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">               
                                   <form action="" method="post" role="form"  enctype="multipart/form-data">

                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">تعديل بيانات : <?php echo $row['ID']; ?></font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
 
 
                  
					<input  type=hidden name="idds"   size="20"   value="<?php echo $row['ID']; ?>" required="required"   class="form-control"  >

<div class="row">


 

<div class="form-group col-lg-3">
<label>تاريخ الصرف </label>
<input  name="T1"   size="20"   type=date required="required"   class="form-control"  value="<?php echo $row['exchange_date']; ?>">
</div> 

<div class="form-group col-lg-3">
<label>مبلغ الصرف </label>
<input  name="T2"   size="20"     required="required"   class="form-control"  value="<?php echo $row['exchange_amount']; ?>"  >
</div> 

<div class="form-group col-lg-3">
<label> طريقة الصرف<font color=red>*</font></label>
<select  size="1" name="T5"   required    style="width: 100%;"  class="form-control input-sm select2">
<option><?php echo $row['exchange_type']; ?></option>
<option></option>
<?php
$query2 = "select * from payments_type  ";
$result2 = mysqli_query($conn,$query2);
while($row2=mysqli_fetch_array($result2))
{
?>
<option><?php echo $row2['name']; ?></option>
<?php  } ?>
</select>
</div>

<div class="form-group col-lg-3">
<label> بند الصرف<font color=red>*</font></label>
<select  size="1" name="T3"   required    style="width: 100%;"  class="form-control input-sm select2">
<option><?php echo $row['exchange_item']; ?></option>
<option></option>
<?php
$query2 = "select * from exchange_item";
$result2 = mysqli_query($conn,$query2);
while($row2=mysqli_fetch_array($result2))
{
?>
<option><?php echo $row2['name']; ?></option>
<?php  } ?>
</select>
</div>


<div class="form-group col-lg-12">
<label> السيد/السادة   </label>
<input  name="T55"   size="20"     value="<?php echo $row['exchange_name']; ?>"   required="required"   class="form-control"    >
</div> 



<div class="form-group col-lg-10">
<label>تفاصيل الصرف<font color=red></font></label>
<textarea  name="T4"      required       class="form-control input-sm"  ><?php echo $row['exchange_notes']; ?></textarea>
</div>  

<div class="form-group col-lg-2">
<label>إرفاق ملف<font color="#FF0000"></font></label><br>
 
<div class="btn btn-default btn-file">
<i class="fa fa-file-pdf-o    fa-3x btn-icon"></i>  
<input type="file" name="myFile1"          accept="application/pdf , image/*"          >
 
</div>

</div>



</div>                    
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
                    <input type="submit" class="btn btn-success " value="حفظ التغيير" name="edit">
                    <input type="submit" class="btn btn-Warning " value="حفظ المرفق" name="edit1">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>                     
 <div class="example-modal">
            <div class="modal" id="myModaDelete<?php echo $row['ID']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
               <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">حذف بيانات : <?php echo $row['ID']; ?></font><font size="5"></font></b>
					<input  type=hidden name="idd"   size="20"   value="<?php echo $row['ID']; ?>" required="required"   class="form-control"  >

                  </div>
                  <div class="modal-body">
                  
<div class="row">
<div class="form-group col-lg-12">
<b><label>هل تريد حقًا حذف هذه البيانات ؟</label></b>
 
</div>
</div>                    
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
<?php if($_SESSION['acount_type']==1) { ?><input type="submit" class="btn btn-danger"  value="حذف" name="delete"><?php } else { ?>
لا يوجد صلاحية الحذف
<?php } ?>                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>                     
<?php 
}
} 
?>
  <tr>
 
                        <td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td>
                        <td align="right"><p align="center"><i><b>الاجمالي</b></i></td>
                        <td align="right"><p align="center"><i><b><?php echo $all; ?></b></i></td>
                        <td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td>
                        <td align="right">&nbsp;</td>
 
						
                        <td align="center">
                        &nbsp;</td>
 
						
                        <td align="center">
                        &nbsp;</td>
 
						
                        <td align="center">
                                                &nbsp;</td>
                        <td align="center">
&nbsp;</td>

 
                      </tr>                     </tbody>
                  
                  </table>
               
                  
 

 

                 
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
 $branches= mysqli_real_escape_string($conn,$_POST['branches']); 
 
 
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



$sql="insert into expenses set Branches='$branches',exchange_name='$T5',exchange_date='$T1',exchange_amount='$T2',exchange_item='$T3',exchange_notes='$T4',exchange_type='$T5',attachments_file='$name1',date='$synch_timestamp',user_ID='$_SESSION[user_ID]'  ";
if(mysqli_query($conn,$sql))
{
$last_id = mysqli_insert_id($conn);
echo '<script>
function myFunction() {
document.getElementById("snackbar").style.visibility = "hidden";
}
 document.getElementById("snackbar").style.visibility = "visible";
 window.setTimeout("hideMsg()", 1000); </script>';
?><meta http-equiv="refresh" content="2;url=<?php echo( $self ); ?>"><?php
}
}
elseif(isset($_POST['edit'])) {
 $T1 = mysqli_real_escape_string($conn,$_POST['T1']);
 $T2 = mysqli_real_escape_string($conn,$_POST['T2']); 
 $T3 = mysqli_real_escape_string($conn,$_POST['T3']); 
 $T4 = mysqli_real_escape_string($conn,$_POST['T4']); 
 $T5 = mysqli_real_escape_string($conn,$_POST['T5']); 
 $T6 = mysqli_real_escape_string($conn,$_POST['T6']); 
 $T7 = mysqli_real_escape_string($conn,$_POST['T7']); 
 $T8 = mysqli_real_escape_string($conn,$_POST['T8']); 
 $ids = mysqli_real_escape_string($conn,$_POST['ids']); 
 $stop = mysqli_real_escape_string($conn,$_POST['stop']); 
 $T55 = mysqli_real_escape_string($conn,$_POST['T55']); 

$sql="update expenses set exchange_name='$T55',exchange_date='$T1',exchange_amount='$T2',exchange_item='$T3',exchange_notes='$T4',exchange_type='$T5',date='$synch_timestamp',user_ID='$_SESSION[user_ID]' where ID='$idds'";
if(mysqli_query($conn,$sql))
{
$last_id = mysqli_insert_id($conn);
echo '<script>
function myFunction() {
document.getElementById("snackbar2").style.visibility = "hidden";
}
 document.getElementById("snackbar2").style.visibility = "visible";
 window.setTimeout("hideMsg()", 1000); </script>';
?><meta http-equiv="refresh" content="2;url=<?php echo( $self ); ?>"><?php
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
 $ids = mysqli_real_escape_string($conn,$_POST['ids']); 
 $stop = mysqli_real_escape_string($conn,$_POST['stop']); 
 $T55 = mysqli_real_escape_string($conn,$_POST['T55']); 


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



$sql="update expenses set exchange_name='$T55',exchange_date='$T1',exchange_amount='$T2',exchange_item='$T3',exchange_notes='$T4',
exchange_type='$T5',date='$synch_timestamp',user_ID='$_SESSION[user_ID]',attachments_file='$name1' where ID='$idds'";
if(mysqli_query($conn,$sql))
{
$last_id = mysqli_insert_id($conn);
echo '<script>
function myFunction() {
document.getElementById("snackbar2").style.visibility = "hidden";
}
 document.getElementById("snackbar2").style.visibility = "visible";
 window.setTimeout("hideMsg()", 1000); </script>';
?><meta http-equiv="refresh" content="2;url=<?php echo( $self ); ?>"><?php
}
}




elseif(isset($_POST['delete'])) {
 $idd = mysqli_real_escape_string($conn,$_POST['idd']); 

$sql="delete from expenses where ID='$idd'";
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