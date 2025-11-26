<?php 
require_once("config.php");
if(isset($_POST["cn"]))
{
    $cn=$_POST["cn"];
    $select="select * from states where country_id='$cn'";
    $exe=mysqli_query($con,$select);
    while($fetch=mysqli_fetch_array($exe))
    {
        ?>

        <option value="<?php echo $fetch["id"];?>"><?php echo $fetch["statename"];?></option>
           
        <?php
    }
}


if(isset($_POST["st"]))
{
    $st=$_POST["st"];
    $select="select * from cities where state_id='$st'";
    $exe=mysqli_query($con,$select);
    while($fetch=mysqli_fetch_array($exe))
    {
        ?>

        <option value="<?php echo $fetch["id"];?>"><?php echo $fetch["cityname"];?></option>
           
        <?php
    }
}



if(isset($_POST["cat"]))
{
    $cat=$_POST["cat"];
    $select="select * from products where catid='$cat'";
    $exe=mysqli_query($con,$select);
    while($fetch=mysqli_fetch_array($exe))
    {
        ?>
      
      <tr>
       <td><?php echo $fetch["pid"];?></td>
       <td><img src="<?php echo $fetch["photo"];?>" style="width:95px; height:95px"></td>
       <td><?php echo $fetch["pname"];?></td>
       <td><?php echo $fetch["qty"];?></td>
       <td><?php echo $fetch["price"];?></td>
       <td><?php echo $fetch["offerprice"];?></td>
       <td><?php echo $fetch["descriptions"];?></td>
       <td><a href="#" class="btn btn-danger btn-sm bg-danger text-white">delete</a></td>

      </tr>
        
        <?php
    }
}


?>