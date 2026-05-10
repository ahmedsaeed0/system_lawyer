<?php
error_reporting(0);
include('session.php'); 
include('font.php'); 
include ("conn.php");
$sql="insert into user_login (username,date,time) values('$_SESSION[username]',CURDATE(),NOW()) on duplicate key update time=NOW()";
if(mysqli_query($conn,$sql))
{
}

 $query  = "select * from  user where ID='$_GET[ID]'";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
while($row11=mysqli_fetch_array($result))
{
  $acount_type=$row11['acount_type'];
}


 
$sql=" insert into user_button set username='$_GET[ID]'";
if(mysqli_query($conn,$sql))
{
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>المستخدمين</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="favicon.ico"/>
<script type="text/javascript">
function framePrint(whichFrame){
parent[whichFrame].focus();
parent[whichFrame].print();
}
</script>

 
	<script type="text/javascript"> 
    function checkAll(checkId){     
       var inputs = document.getElementsByTagName("input");     
          for (var i = 0; i < inputs.length; i++) {   
                    if (inputs[i].type == "radio" && inputs[i].id == checkId) {  
                                   if(inputs[i].checked == true) {               
                                        inputs[i].checked = false ;         
                                               } else if (inputs[i].checked == false ) { 
                                                                  inputs[i].checked = true ;    
                                                                              }            }          }      }
                                                                              </script>



</head>
<body class="skin-blue">
<div class="wrapper">      
<? include("header.php"); ?>
<? include("sidebar.php"); ?>

<div class="content-wrapper">

<section class="content-header" dir=rtl>
<h1><small>صلاحيات المستخدمين    </small></h1>
</section>

 



 
<section class="content" dir=rtl>
<div class="box box-info">
<div class="box-body">


 

 <?
 $query  = "select * from  user where ID='$_GET[ID]'";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
while($row11=mysqli_fetch_array($result))
{
  $acount_type=$row11['acount_type'];
}



$ii=0;
$query  = "select * from  user_button  where username='$_GET[ID]'";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row11=mysqli_fetch_array($result))
{
?>

<table    class="table table-bordered table-striped"  id="example2"   dir=ltr>

 		
 
<form method="POST" action="">
 

 		
 
<tr>
																	<td align="center" width="35" bgcolor="#53A3A3">
																	<b>
																	<font face="Droid Arabic Kufi" size="2" color="#FFFFFF">
																	فتح</font></b></td>
																	</span>
																	<td align="center" width="37" bgcolor="#53A3A3">
																	<b>
																	<font face="Droid Arabic Kufi" size="2" color="#FFFFFF">
																	إغلاق</font></b></td>
														<span lang="en-us">
																	<td align="center" bgcolor="#53A3A3" width="1203" rowspan="2">
																	<font face="Droid Arabic Kufi" size="2" color="#FFFFFF">
																	<b>الصفحة</b></font></td>
																	</span>
																	<td align="center" bgcolor="#53A3A3" width="47" rowspan="2">
																	<font face="Droid Arabic Kufi" size="2" color="#FFFFFF">م</font></td>
																</tr>
 

<tr>
																	<td align="center" width="35" bgcolor="#53A3A3">
																	<span lang="en-us">
																	<font color="#FFFFFF" face="Droid Arabic Kufi">
																	<input type="checkbox" id="chk_new3"  onclick="checkAll('radio[5]');" name="C19" value="ON" ></font></span></td>
																	<td align="center" width="37" bgcolor="#53A3A3">
																	<span lang="en-us">
																	<font color="#FFFFFF" face="Droid Arabic Kufi">
																	<input type="checkbox" id="chk_new"  onclick="checkAll('radio[1]');" ></font></span></td>
																</tr>
 														<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																	<td align="right" width="1203" dir="rtl"><i class="fa fa-inbox  text-green fa-2x "></i>
																	صندوق الوارد</td>
																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>																<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																	<td align="right" width="1203" dir="rtl"><i class="fa fa-envelope  text-green fa-2x "></i>
																	الرسائل 
																	المرسلة</td>
																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
</tr> 
	<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																	<td align="right" width="1203" dir="rtl"><i class="fa fa-trash-o  text-green fa-2x "></i>
																	المحذوفات
																	 </td>
																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
</tr> 

					<tr> 
																	<td align="center" width="35" bgcolor="#53A3A3">	
																	&nbsp;</td>
																	<td align="center" width="37" bgcolor="#53A3A3">	
																	&nbsp;</td>
																	<td align="right" width="1203" bgcolor="#53A3A3" dir="rtl">
																	<font style="font-size: 9pt; text-decoration: none; font-weight: 700" face="Droid Arabic Kufi" color="#FFFFFF">
																	العقود والقضايا
</font></td>

																                         
																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font face="Droid Arabic Kufi" size="2" color="#FFFFFF"><? echo $ii; ?></font></td>
																</tr>																
																														
 

				<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																	<td align="right" width="1203" dir="rtl"><i class="fa  fa-archive   fa-2x"></i>
																	العقود والقضايا</td>
																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
</tr>


<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	 <i class="fa  fa-clock-o   fa-2x"></i>	 
																	<font face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none"> 
																	  مواعيد الجلسات</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>
																
																
				<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																	<td align="right" width="1203" dir="rtl"><i class="fa  fa-archive   fa-2x"></i>
																	العقود والقضايا المحولة للموظف </td>
																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
</tr>
															
 

														<span lang="en-us">
 

                                                                 
																	
																	

 														<tr><? $ii++; ?>
																	<td align="center" width="35" bgcolor="#53A3A3">	
																	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"></td>
																	<td align="center" width="37" bgcolor="#53A3A3">	
																	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></td>
																	<td align="right" width="1203" bgcolor="#53A3A3" dir="rtl">
																	<font style="font-size: 9pt; text-decoration: none; font-weight: 700" face="Droid Arabic Kufi" color="#FFFFFF">
																	المالية والمحاسبة</font></td>

																                         
																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font face="Droid Arabic Kufi" size="2" color="#FFFFFF"><? echo $ii; ?></font></td>
																</tr>																
															
 

 														<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																	<td align="right" width="1203" dir="rtl"><i class="fa  fa-user text-green fa-2x"></i>
																	التحصيل وسندات القبض
																	 </td>

																                         
																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>																
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																	<td align="right" width="1203" dir="rtl">
																	<font face="Droid Arabic Kufi" style="font-size: 9pt; text-decoration: none" color="#000000"><i class="fa  fa-money text-green fa-2x"></i>
																   التقرير المالي
																	 </font></td>

																                         
																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
</tr> 

																                         
<tr><? $ii++; ?>
																	<td align="center" width="35" bgcolor="#53A3A3">	
																	 
		<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"></td>
															
 

																	<td align="center" width="37" bgcolor="#53A3A3">	
																	 
		<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></td>
															
 

																	<td align="right" width="1203" bgcolor="#53A3A3" dir="rtl">	
																	 
		<font face="Droid Arabic Kufi" style="font-size: 9pt; font-weight: 700; text-decoration:none" color="#FFFFFF">المصروفات وسندات الصرف</font><font color="#FFFFFF">
		</font> </td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font face="Droid Arabic Kufi" size="2" color="#FFFFFF"><? echo $ii; ?></font></td>
																</tr>    
															
 

																    <tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	<p dir="rtl"><i class="fa fa-dollar fa-2x    "></i>	
																	<font face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none">تسجيل المصروفات</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>                                                                                                                                
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl"><i class="fa fa-rotate-left   fa-2x    "></i>
																	<font face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none"> 
																	تقرير بالمصروفات
																	 </font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr> 	                                                                    	                                                                
																
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	<font color="#FF0000">	 <i class="fa fa-rotate-right   fa-2x    "></i>
																	<font face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none">  تقرير بالايرادات والمصروفات</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>                               
															
 

																                         
<tr> 
																	<td align="center" width="1322" bgcolor="#CCFF99" colspan="4">	
																	 
 

 </td>
															
 

																</tr>      
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	 	<i class="fa  fa-bar-chart   fa-2x"></i> 
																	<font face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none"> 
																	  التقارير والملاحظات</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr> 
															
 


															
 

																                         
<tr> 
																	<td align="center" width="1322" bgcolor="#CCFF99" colspan="4">	
																 
 </td>
															
 

																</tr>      
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	<i class="fa fa-user text-red  fa-2x" ></i>	 		
																	<font face="Droid Arabic Kufi" face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none">
  مستخدمين النظام																	  
																	 </font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>      
															
 

																                         
<tr><? $ii++; ?>
																	<td align="center" width="35" bgcolor="#53A3A3">	
 
<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"></td>
															
 

																	<td align="center" width="37" bgcolor="#53A3A3">	
 <input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></td>
															
 

																	<td align="right" width="1203" bgcolor="#53A3A3" dir="rtl">	
 
<font style="font-size: 9pt; text-decoration: none; font-weight: 700" face="Droid Arabic Kufi" color="#FFFFFF">  الإعدادت العامة للنظام
</font> 
</td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font face="Droid Arabic Kufi" size="2" color="#FFFFFF"><? echo $ii; ?></font></td>
																</tr>      
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl"><i class="fa  fa-download text-red  fa-2x" ></i>
																	<font face="Droid Arabic Kufi" face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none"> النسخ الاحتياطي</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>      
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl"><i class="fa  fa-users text-red  fa-2x" ></i>
																	<font face="Droid Arabic Kufi" face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none">نوع العميل</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>      
															
 

  <tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl"><i class="fa fa-cc-visa text-red  fa-2x" ></i>
																	<font face="Droid Arabic Kufi" face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none">طرق الدفع</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>  
																


  <tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl"><i class="fa fa-credit-card text-red  fa-2x" ></i>
																	<font face="Droid Arabic Kufi" face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none">بنود الصرف</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr> 
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl"><i class="fa fa-user text-red  fa-2x" ></i>
																	<font face="Droid Arabic Kufi" face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none"> نوع الموظف</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr> 
															
 

																<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl"><i class="fa  fa-home text-red  fa-2x" ></i>
																	<font face="Droid Arabic Kufi" face="Droid Arabic Kufi" color="#000000" style="font-size: 9pt; text-decoration:none">الإدارات والفروع</font></td>
															
 

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>
															
 

       
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	</span>
																                         
																	<td align="right" width="1203" dir="rtl"><i class="fa  fa-map-marker text-red  fa-2x" ></i>
																	<font style="font-size: 9pt; text-decoration: none" face="Droid Arabic Kufi" color="#000000">إدارة المناطق</font></td>
															
 


														<span lang="en-us">
 

                                                                 
																	
																	

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>      
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	</span>
																                         
																	<td align="right" width="1203" dir="rtl"><i class="fa  fa-map-marker text-red  fa-2x" ></i>
																	<font style="font-size: 9pt; text-decoration: none" face="Droid Arabic Kufi" color="#000000">ادارة المدن والمحافظات</font></td>
															
 


														<span lang="en-us">
 

                                                                 
																	
																	

																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>      
															
 

  <tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	&nbsp;</td>
															
 


																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>  
																


  <tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	&nbsp;</td>
															
 


																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr> 
															
 

<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	&nbsp;</td>
															
 


																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr> 
															
 

																<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	&nbsp;</td>
															
 


																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																</tr>
															
 

																	<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	&nbsp;</td>
															
 


																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																	</tr>	
																	


<tr><? $ii++; ?>
																	<td align="center" width="35">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[5]' <? if($row11[n.$ii]==4) echo 'checked'; ?> value="4" name="R<? echo $ii; ?>"><font size="2">
																	</font>
																	</font> </td>
																	<td align="center" width="37">	
																	<font face="Droid Arabic Kufi">	<input type="radio"  id='radio[1]' <? if($row11[n.$ii]==0) echo 'checked'; ?> value="0"  name="R<? echo $ii; ?>"></font></td>
																                         
																	<td align="right" width="1203" dir="rtl">
																	&nbsp;</td>
															
 


																	<td align="center" width="47" bgcolor="#53A3A3">
																	<font color="#FFFFFF" face="Droid Arabic Kufi" size="2"><? echo $ii; ?></font></td>
																	</tr>
																	



														<span lang="en-us">
 



      
															
 

														<span lang="en-us">
 

 
																
														<span lang="en-us">
 

														<tr>
																	<td align="center" width="1155" height="28" colspan="4">	
																	<input type="submit" class="btn btn-success " value="حفظ" name="add" style="float: left"></td>
																</tr> 																                         
														 

														</form>
														 

														</table><? }}?>
          
          

          
 

                 
                  </div>
</div>
</section>


</div><!-- /.content-wrapper -->
<? include('footer.php'); ?>
    </div><!-- ./wrapper -->
  </body>
</html>

<?
include ("conn.php");

if (isset($_POST['add'])) {
 $user = mysqli_real_escape_string($conn,$_POST['user']);
 



$sql=" UPDATE user_button set 
n1='$R1',n2='$R2',n3='$R3',n4='$R4',n5='$R5',n6='$R6',n7='$R7',n8='$R8',n9='$R9',n10='$R10',
n11='$R11',n12='$R12',n13='$R13',n14='$R14',n15='$R15',n16='$R16',n17='$R17',n18='$R18',n19='$R19',n20='$R20',
n21='$R21',n22='$R22',n23='$R23',n24='$R24',n25='$R25',n26='$R26',n27='$R27',n28='$R28',n29='$R29',n30='$R30'   
where username='$_GET[ID]'";
if(mysqli_query($conn,$sql))
{
 
echo '<script>
function myFunction() {
document.getElementById("snackbar2").style.visibility = "hidden";
}
 document.getElementById("snackbar2").style.visibility = "visible";
 window.setTimeout("hideMsg()", 1000); </script>';
?><meta http-equiv="refresh" content="2;url=<?php echo( $self ); ?>"><?
}
 
mysqli_close($conn);

}



?>