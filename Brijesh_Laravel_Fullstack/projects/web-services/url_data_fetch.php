<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Page Title</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
    
</head>
<body>
    
    <div class="container mt-5 p-5 bg-secondary col-md-8 mx-auto">
    
    <h2 class="text-center text-white">Fetch employee URL data</h2>
    <!-- fetch country list via webservices  -->

    <label>Select Country </label>

    <select name="country" class="form-control">
        <option value="">-select country-</option>
        <?php 
          $url="http://country.io/names.json";
          $data=file_get_contents($url,true);
          $countrylist=json_decode($data,true);  
          foreach($countrylist as $x=>$row)  
           { 

        ?>
        <option value=""><?php echo $row;?></option>
    
        <?php

           }
        ?>
    </select>

     
     
     <table class="table table-responsive bg-white p-5 mt-5 table-borderless table-striped">
        <tr>
            <th>Id</th>
            <th>Name</th>
        </tr>
   
        <?php 
        //http://localhost/api-webservices/employee_data.json
        $url="http://localhost/api-webservices/employee_data.json";
        $data=file_get_contents($url,true);
        $emplist=json_decode($data,true);  
        foreach($emplist as $x=>$row)  
         { 
        ?>
        <tr>
            <td><?php echo $x;?></td>
            <td><?php echo $row;?></td>
        </tr>
        <?php 

         }
    
         ?>
     </table>

    </div>
</body>
</html>