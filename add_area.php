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
<title>مناطق المستخدم</title>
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
<? include("header.php"); ?>
<? include("sidebar.php"); ?>

<div class="content-wrapper">

<section class="content-header" dir=rtl>
<h1><small>مناطق المستخدم    </small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-header with-border">
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                <button class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"><i class="fa fa-times"></i></button>
<h3 class="box-title"> 
<font face="Droid Arabic Kufi" color="#0000FF"><?
$i=0;
$query = "select * from user where ID='$_GET[teacher_id]'  ";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
 echo $row['name'];  }} ?>  </font>   
</h3>
</div>
<div class="box-body">
<form role="form" action="" method="post">
                    <!-- text input -->
                     
                    
                     
                    
                    
                     

                    <!-- textarea -->
                     
                  <table class="table table-striped"  >
                  
                  <tr>
									<th align="center" height="25"  ><p align =center >
						المنطقة</p></th>
						
						
						
						
									<th align="center" height="25" width="28">
							
								&nbsp;</th>
								</tr>
								
								
							<?
$i=0;
$query = "select * from 	branches ";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{


$query1 = "select * from user_area where user_ID='$_SESSION[user_ID]' and area_ID='$row[Branches_ID]'";
$result1 = mysqli_query($conn,$query1);
$rows1 = mysqli_num_rows($result1 );
if($rows1 > 0 )
{ $ok=1; } else { $ok=0; }
?>								
							<tr>
									<td align="center" height="25"  >
						<font face="Droid Arabic Kufi">
						
						<input  type=hidden name="area_ID[]" size="20"   class="form-control"   dir="rtl" value="<? echo $row['Branches_ID']; ?>">
						<? echo $row['Branches_name']; ?></font></td>
						
						
						
						
									<td align="center" height="25" width="28">
							
								<span lang="ar-sa">						
							
								<font face="Droid Arabic Kufi">						
							
<input name="checkbox[]" type="checkbox" <? if($ok==1) echo 'checked'; ?> id="checkbox[]" value="<?php echo $i++;?>"   ></font></span></td>
								</tr>
<?
}}
?>
							</table>               

                    <!-- input states -->
                     
                     
                    
                     
                    
                    
                    <div class="form-group has-error">
 
<input type="submit" value="اضافة التغييرات" name="B1"  onclick="return confirm('هل تريد اضافة التغيرات ؟')" class="btn btn-warning " style="float: left"> 

 
<p>&nbsp;</div>
 
                  </form></div>
</div>
</section>


</div><!-- /.content-wrapper -->
<? include('footer.php'); ?>
    </div><!-- ./wrapper -->
  </body>
</html><?

include ("conn.php");
if (isset($_POST['B122'])) {

 $area_ID= mysqli_real_escape_string($conn,$_POST['area_ID']);
 
 

$sql="insert into user_area set user_ID='$_GET[teacher_id]',area_ID='$area_ID'  ";
if(mysqli_query($conn,$sql))
{
echo '<script>
function myFunction() {
document.getElementById("snackbar").style.visibility = "hidden";
}
 document.getElementById("snackbar").style.visibility = "visible";
 window.setTimeout("hideMsg()", 2000); </script>';
?><meta http-equiv="refresh" content="2;url=<?php echo( $self ); ?>"><?
}
}


 
if (isset($_POST['B1'])) {

$sql="delete from user_area where user_ID='$_GET[teacher_id]'  ";
if(mysqli_query($conn,$sql))
{
 
}
if($checkbox){ 
foreach($_POST['checkbox'] as $i) { 
 $area_ID= mysqli_real_escape_string($conn,$_POST['area_ID'][$i]);
 



$sql="insert into  user_area set user_ID='$_GET[teacher_id]',area_ID='$area_ID'";
if(mysqli_query($conn,$sql))
{
?><meta http-equiv="refresh" content="2;url=<?php echo( $self ); ?>"><?
}
 
 

 


}
echo '<script>
function myFunction() {
document.getElementById("snackbar2").style.visibility = "hidden";
}
 document.getElementById("snackbar2").style.visibility = "visible";
 window.setTimeout("hideMsg()", 2000); </script>';
}}


?>