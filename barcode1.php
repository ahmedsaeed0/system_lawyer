 <?php
error_reporting(0);
//include('session.php'); 
//include('font.php'); 
include ("conn.php");
 
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>الباركود</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
 
 <style>
 
 

 @media print{
 

    #Header, #Footer { display: none !important; }
    .noprint {
        display: none;
    }

}

 
 
</style>

</head>
<body>

 
 
          
 <?
include ("conn.php");
$invoice_ID1= mysqli_real_escape_string($conn,htmlspecialchars(intval($_GET['invoice_ID']), ENT_QUOTES, "utf-8")); 
$query = "select DISTINCT name,ID_Number,invoice.invoice_ID from   category,test_package,tests_name,invoice_items,invoice,patient
 where  invoice.invoice_ID='$invoice_ID1' and   invoice_items.test_package_ID= test_package.id and 
 tests_name.IDs=test_package.test_ID and category.ID=tests_name.ID and invoice.invoice_ID=invoice_items.invoice_ID and patient.patient_ID=invoice.patient_ID";
$result = mysqli_query($conn,$query);
$rows = mysqli_num_rows($result );
if($rows > 0 )
{
while($row=mysqli_fetch_array($result))
{
?>

 
<center>
 <? echo $row['name']; ?>
 <br><img alt="testing" src="barcode.php?text=<? echo $row['ID_Number']; ?>&size=15&print=true"   />
</center>              


 

<? } } ?>         
 
 


<div class="noprint" align=center>
<input type="button" value="طباعة " name="B1" class="sub2" onclick ='window.print();return false' style="float: center"></div> 
              
                  
 

 

                 
 
  </body>
</html>

 