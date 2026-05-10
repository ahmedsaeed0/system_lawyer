<meta http-equiv="Content-Type" content="text/html; charset=utf-8"><option></option>

<?php
   
           
if(isset($_POST['get_option']))
{
include ("conn.php");
$state = $_POST['get_option'];
$query = "select * from mainapp_city where zone_id='$state'  ";
$result = mysqli_query($conn,$query);
while($row=mysqli_fetch_array($result))
{
       echo "<option value=".$row['id']." >".$row['designation']."</option>";
}
 exit;
}

?>