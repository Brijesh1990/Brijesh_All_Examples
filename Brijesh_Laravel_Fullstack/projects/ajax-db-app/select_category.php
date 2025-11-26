<?php
require_once("config.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Page Title</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- call ajax using jquery -->
    <script>
        function str(val)
        {
            $.ajax({
 
                type:"POST",
                url:"loaddata.php",
                data:"cat="+val,
                success:function(data)
                {
                    $("#prod").html(data);

                }

            });
        }


      
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
    <style>
        body 
        {
            background-color: aliceblue;
        }
    </style>
</head>
<body>
    <div class="container p-5 mt-3">
        <h2  class="text-center">Select Category</h2>
        <div class="row">
            <div class="col-md-5 mx-auto">
                <form method="post">
          

                  
                    <div class="input-group mt-3">
                        <select  name="country" onchange="return  str(this.value)" id="cat" placeholder="country" required class="form-control">
                            <option value="">-select Category-</option>
                            <?php 
                            $select="select * from categories";
                            $exe=mysqli_query($con,$select);
                            while($fetch=mysqli_fetch_array($exe))
                            {
                            ?>
                            <option value="<?php echo $fetch["catid"];?>"><?php echo $fetch["catname"];?></option>
                         
                            <?php 
                            }
                            ?>
                        </select>
                    </div>
                </form>

            </div>
        </div>

        <table class="table table-responsive table-bordered p-4 mt-5" id="prod" align="center">

        </table>
    </div>
    
    
</body>
</html>