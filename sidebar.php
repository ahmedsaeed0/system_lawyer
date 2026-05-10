
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
</head>

 <aside class="main-sidebar"><!-- The Right Sidebar -->
      <aside class="control-sidebar control-sidebar-dark">
        <!-- Content of the sidebar goes here -->
      </aside>
      <!-- The sidebar's background -->
      <!-- This div must placed right after the sidebar for it to work-->
      <div class="control-sidebar-bg"></div>
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar"> 
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
            <?php if(!empty($current_user['image'])) { ?> <img src="dist/img/<?php echo $current_user['image']; ?>" class="img-circle" alt="User Image" />
            <?php } else { ?> 
            <?php if($_SESSION['Branches']==3) { ?><img src="dist/img/avatar2.png" class="img-circle" alt="User Image" /><?php } else { ?>
            <img src="dist/img/avatar5.png" class="img-circle" alt="User Image" />
            <?php } ?>
            
            <?php } ?>
            </div>
            <div  >
              <p align="center">  <font color="#FFFFFF">  <?php   echo $nname; ?></font></p>

              <p align="center">

              <a href="#"> متصل <i class="fa fa-circle text-success"></i></a>
            </div>
          </div>
          <!-- search form -->
          <form method="post" class="sidebar-form"  action="#">
            <div class="input-group">

               <span class="input-group-btn">
                <button type='submit' name='search' id='search-btn' class="btn btn-flat"><i class="fa fa-search"></i></button>
              </span>
                         <input type="text" name="find" class="form-control" placeholder="البحث عن عميل" dir="RTL"/ >

            </div>
          </form>
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          

 
     <?php
$i=0;
 
$result11=mysqli_query($conn,"select* from   user_button where  username='$_SESSION[user_ID]'");
while($row11=mysqli_fetch_array($result11))
{
  $row11['ID'];
?>  <ul class="sidebar-menu" dir="rtl">
<li class="header"></li>

 

 <?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="mailbox.php#top" >
 <font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa fa-inbox  text-green fa-2x "></i>&nbsp;&nbsp; المهام الواردة
 <span class="label label-primary pull-left">                                                                  <?php
include ("conn.php");
$query1 = "select count(Recepion)as Recepion from  inbox,user   where user.ID=inbox.Recepion    and username='$_SESSION[username]' and msg_delete=0  and msg_read=0";
$result1 = mysqli_query($conn,$query1);
while($row1=mysqli_fetch_array($result1))
{
echo $co=$row1['Recepion'];
}
?></span></font></a></li> <?php } ?>
 
 
 <?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="sent.php#top" >
 <font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa fa-envelope  text-green fa-2x "></i>&nbsp;&nbsp; المهام المرسلة
 
</font></a></li> <?php } ?>


 <?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="trash.php#top" >
 <font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa fa-trash-o  text-green fa-2x "></i>&nbsp;&nbsp; المهام المحذوفة
   <span class="label label-primary pull-left">                                                                 <?php
include ("conn.php");
$query1 = "select count(Recepion)as Recepion from  inbox,user   where user.ID=inbox.Recepion    and username='$_SESSION[username]' and msg_delete=1 ";
$result1 = mysqli_query($conn,$query1);
while($row1=mysqli_fetch_array($result1))
{
echo $co=$row1['Recepion'];
}
?></span></font></a></li> <?php } ?>

 

 
 
<li class="treeview">
<a href="#">
<i class="fa  fa-archive   fa-2x"></i>
 <font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt">&nbsp;&nbsp;العقود والقضايا  </font>
<i class="fa fa-angle-left pull-left"></i>
</a><ul class="treeview-menu"> 

<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="customer.php#top"  ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-archive   fa-2x"></i>&nbsp;&nbspالعقود والقضايا</font></a></li> <?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="appointments.php#top"  ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-clock-o   fa-2x"></i>&nbsp;&nbspمواعيد الجلسات</font></a></li> <?php } ?>
 
</ul>
</li> 

 
 


<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="mycustomer.php#top"  ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-files-o   fa-2x"></i>&nbsp;&nbspالعقود والقضايا المحولة للموظف</font></a></li> <?php } ?>


<?php   $i++; if($row11['n'.$i]>=1) { ?>
<li class="treeview">
<a href="#">
<i class="fa  fa-user   fa-2x"></i>
 <font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt">&nbsp;&nbsp;المالية والمحاسبة</font>
<i class="fa fa-angle-left pull-left"></i>
</a><ul class="treeview-menu"><?php } ?>

<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="receipt.php#top"  ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-user text-green fa-2x"></i>&nbsp;&nbsp التحصيل وسندات القبض</font></a></li> <?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="rep_receipt.php#top"  ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-money text-green fa-2x"></i>&nbsp;&nbsp التقرير المالي</font></a></li> <?php } ?>
 
</ul>
</li> 


<?php   $i++; if($row11['n'.$i]>=1) { ?>

<li class="treeview">
<a href="#">
<i class="fa  fa-money fa-2x"></i>
 <font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt">&nbsp;&nbsp;المصروفات وسندات الصرف  </font>
<i class="fa fa-angle-left pull-left"></i>
</a>
<ul class="treeview-menu"><?php } ?>

<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="expenses.php#top"  ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa fa-dollar fa-2x    "></i>&nbsp;&nbspتسجيل المصروفات</font></a></li> <?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="report_expenses.php#top"  ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa fa-rotate-left   fa-2x    "></i>&nbsp;&nbspتقرير بالمصروفات</font></a></li> <?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="all_expenses.php#top"  ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa fa-rotate-right   fa-2x    "></i>&nbsp;&nbspتقرير بالايرادات والمصروفات</font></a></li> <?php } ?>
 
</ul>
</li> 

<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="report.php#top"  ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-bar-chart   fa-2x"></i>&nbsp;&nbspالتقارير والملاحظات </font></a></li> <?php } ?>


 
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="users.php#top" ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa fa-user text-red  fa-2x" ></i>&nbsp;&nbsp;مستخدمين النظام </font></a></li><?php } ?>
 
         
<?php   $i++; if($row11['n'.$i]>=1) { ?>
 <li class="treeview">
<a href="#">
<i class="fa fa-cog  fa-2x"></i>
<font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt">&nbsp;&nbsp;الإعدادت العامة للنظام</font>
<i class="fa fa-angle-left pull-left"></i>
</a>
<ul class="treeview-menu"><?php } ?>

<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="backup.php" ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-download text-red  fa-2x" ></i>&nbsp;&nbsp;النسخ الاحتياطي</font></a></li><?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="category.php" ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-users text-red  fa-2x" ></i>&nbsp;&nbsp;نوع العميل</font></a></li><?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="payments_type.php" ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa fa-cc-visa text-red  fa-2x" ></i>&nbsp;&nbsp;طرق الدفع</font></a></li><?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="exchange_item.php" ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa fa-credit-card text-red  fa-2x" ></i>&nbsp;&nbsp;بنود الصرف  </font></a></li><?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="emp_type.php" ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-user text-red  fa-2x" ></i>&nbsp;&nbsp;نوع الموظف</font></a></li><?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="branches.php" ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-home text-red  fa-2x" ></i>&nbsp;&nbsp;الإدارات والفروع</font></a></li><?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="mainapp_zone.php" ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-home text-red  fa-2x" ></i>&nbsp;&nbsp;ادارة المناطق  </font></a></li><?php } ?>
<?php $i++; if($row11['n'.$i]>=1) { ?><li dir="rtl" align="right">	 <a href="mainapp_city.php" ><font face="Droid Arabic Kufi" color="#ffffff" style="font-size: 9pt"><i class="fa  fa-home text-red  fa-2x" ></i>&nbsp;&nbsp;ادارة المدن والمحافظات  </font></a></li><?php } ?>
 
 

</ul>
</li> 

 
   
 
 

   
</ul><?php } ?>
 </section><!-- /.sidebar --></aside>