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
                data:"cn="+val,
                success:function(data)
                {
                    $("#st").html(data);

                }

            });
        }


        function str1(val)
        {
            $.ajax({
 
                type:"POST",
                url:"loaddata.php",
                data:"st="+val,
                success:function(data)
                {
                    $("#ct").html(data);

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
        <h2  class="text-center">Register Form</h2>
        <div class="row">
            <div class="col-md-5 mx-auto">
                <form method="post">
                    <div class="input-group mt-3">
                        <input type="file" name="img" required class="form-control">
                    </div>
                    
                    <div class="input-group mt-3">
                        <input type="text" name="email" placeholder="Email" required class="form-control">
                    </div>
                    <div class="input-group mt-3">
                        <input type="password" name="pass" placeholder="Password" required class="form-control">
                    </div>

                    <div class="input-group mt-3">
                        <input type="text" name="phone" placeholder="phone" required class="form-control">
                    </div>

                    <div class="input-group mt-3">
                        <select  name="country" onchange="return  str(this.value)" id="cn" placeholder="country" required class="form-control">
                            <option value="">-select country</option>
                            <?php 
                            $select="select * from countries";
                            $exe=mysqli_query($con,$select);
                            while($fetch=mysqli_fetch_array($exe))
                            {
                            ?>
                            <option value="<?php echo $fetch["id"];?>"><?php echo $fetch["countryname"];?></option>
                         
                            <?php 
                            }
                            ?>
                        </select>
                    </div>

                    <div class="input-group mt-3">
                        <select  name="state" id="st" onchange="return str1(this.value)" placeholder="state" required class="form-control">
                            <option value="">-select state</option>
                            <option value=""></option>
                        </select>
                    </div>


                    <div class="input-group mt-3">
                        <select  name="city" id="ct" placeholder="city" required class="form-control">
                            <option value="">-select city</option>
                            <option value=""></option>
                        </select>
                    </div>


                    <div class="input-group mt-3">
                        <input type="submit" name="reg"  value="SignUp" class="btn btn-sm btn-primary text-white">
                    </div>

                </form>

            </div>
        </div>
    </div>
    
    
</body>
</html>