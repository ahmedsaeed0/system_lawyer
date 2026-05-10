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
<title>إدارة المدن والمحافظات</title>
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
<h1><small>إدارة المدن والمحافظات  </small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-body">


<p style="text-align: left"> <a href="" class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i>  اضافة جديد</a></p>

<div class="example-modal">
            <div class="modal" id="myModal" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">اضافة مدينة جديدة</font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
                  
<div class="row">


<div class="form-group col-lg-12">
<label>المنطقة</label>
<select style="font-family: Arial"  size="1" required="required" name="T1" class="form-control" >
<option></option>
<?php
$query = "select * from mainapp_zone";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
?>
<option value="<?php echo $row['id']; ?>"><?php echo $row['designation']; ?></option>
<?php } } ?>
</select>
</div>

<div class="form-group col-lg-12">
<label>المدينة</label>
<input  name="T2" id="T2" size="20"   required="required"   class="form-control"  >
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
          
          

          
<table id='example2'  class="table table-bordered table-striped"  >
                    <thead>
                      <tr>
                        <th align="right"><p align="center">#</th>
                        <th align="right"><p align="center">البلد </th>
                        <th align="right"><p align="center">المنطقة</th>
                        <th align="right"><p align="center">المدينة</th>
                        <th align="right"><p align="center"></th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php
include ("conn.php");
$query = "select mainapp_city.id,
mainapp_country.designation as 'country',
mainapp_zone.designation as 'zone',
mainapp_city.designation as 'city' 

from mainapp_country,mainapp_zone,mainapp_city where mainapp_country.id=mainapp_zone.country_id and mainapp_city.zone_id=mainapp_zone.id order by mainapp_zone.designation";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
?>
 <tr>
                        <form method="POST" action="">
                        <td align="right"><p align="center"><?php echo $row['id']; ?></td>
                        <td align="right"><p align="center"><?php echo $row['country']; ?></td>
						<td align="right"><p align="center"><?php echo $row['zone']; ?></td>						
						<td align="right"><p align="center"><?php echo $row['city']; ?></td>						
                        <td align="center">
                        <a href="" data-id="<?php echo $row['id']; ?>" data-target="#myModaEdit<?php echo $row['id']; ?>" data-toggle="modal" class="btn btn-info btn-sm   "><i class="fa fa-pencil"></i> </a>
                        <a href="" data-id="<?php echo $row['id']; ?>" data-target="#myModaDelete<?php echo $row['id']; ?>" data-toggle="modal" class="btn btn-danger btn-sm  "><i class="fa fa-trash-o "></i></a>
</td>
                      	</form>
                      </tr>
<?php 
}
} 
?>
                    </tbody>
                     
                  </table>
<?php
include ("conn.php");
$query = "select * from mainapp_zone,mainapp_city where mainapp_zone.id=mainapp_city.zone_id  ";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{ 
?>                  
<div class="example-modal">
            <div class="modal" id="myModaEdit<?php echo $row['6']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">                <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">تعديل بيانات : <?php echo $row['7']; ?></font><font size="5"></font></b>
                  </div>
                  <div class="modal-body">
 
 
                  

<div class="row">


<div class="form-group col-lg-12">
<label>المنطقة</label>
<select style="font-family: Arial"  size="1" required="required" name="T1" class="form-control" >
<option value="<?php echo $row['0']; ?>"><?php echo $row['1']; ?></option>
<?php
$query1 = "select * from mainapp_zone";
$result1 = mysqli_query($conn,$query1);
$rows1 = mysqli_num_rows($result1 );
if($rows1 > 0 )
{
while($row1=mysqli_fetch_array($result1))
{
?>
<option value="<?php echo $row1['id']; ?>"><?php echo $row1['designation']; ?></option>
<?php } } ?>
</select>
</div>

<div class="form-group col-lg-12">
<label>المدينة / المحافظة</label>
<input  name="T2" id="T2" size="20"   value="<?php echo $row['7']; ?>" required="required"   class="form-control"  >
<input  type=hidden name="id"   size="20"   value="<?php echo $row['6']; ?>" required="required"   class="form-control"  >
</div>  
                  
</div>                    
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">الغاء</button>
                    <input type="submit" class="btn btn-success " value="حفظ" name="edit">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div> <?php   } }  ?>                 
                  
 

<?php
include ("conn.php");
$query = "select * from mainapp_zone,mainapp_city where mainapp_zone.id=mainapp_city.zone_id  ";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{ 
?> <div class="example-modal">
            <div class="modal" id="myModaDelete<?php echo $row['6']; ?>" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
               <form action="" method="post">
                  <div class="modal-header">
					<b><font face="Droid Arabic Kufi" size="5">حذف بيانات : <?php echo $row['7']; ?></font><font size="5"></font></b>
					<input  type=hidden name="idd"   size="20"   value="<?php echo $row['6']; ?>" required="required"   class="form-control"  >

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
                    <input type="submit" class="btn btn-danger" value="حذف" name="delete">
                  </div></form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
<?php } } ?>

                 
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
$sql="insert into  mainapp_city set zone_id='$T1',designation='$T2',pub_date='$synch_timestamp',user_id='$_SESSION[user_ID]'";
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
 $id = mysqli_real_escape_string($conn,$_POST['id']); 

$sql="update mainapp_city set zone_id='$T1',designation='$T2',modified='$synch_timestamp',user_id='$_SESSION[user_ID]' where id='$id'";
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

$sql="delete from mainapp_city  where id='$idd'";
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