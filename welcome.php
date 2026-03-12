
    <?php
       if ($_SERVER["REQUEST_METHOD"]=="POST"){
          $schoolname=test_input($_POST["college"]);
          $studentname=test_input($_POST["sname"]);
          $class=test_input($_POST["class"]);
          $gender=test_input($_POST["gender"]);
          $dateofbirth=test_input($_POST["dateofbirth"]);
          $rainyday=test_input($_POST["rainyday"]);
          $day=test_input($_POST["day"]);

       }
         function test_input($data){
            $data=trim($data);
            $data=stripcslashes($data);
            $data=htmlspecialchars($data);
            return $data;
        }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Form data table</title>
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-5">
        <h2 class="mb-4">Student Details</h2>
        <table class="table table-bordered table-striped">
              <thead class="table-dark">
                <tr>
                    <th>College name</th>
                    <th>Student name</th>
                    <th>Class</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Rainy day</th>
                    <th>Choose day</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                    <td><?php echo $schoolname;?></td>
                    <td><?php echo $studentname?></td>
                    <td><?php echo $class?></td>
                    <td><?php echo $gender?></td>
                    <td><?php echo $dateofbirth?></td>
                    <td><?php echo $rainyday?></td>
                    <td><?php echo $day?></td>
                    
                </tr>
                
              </tbody>
        </table>
        <hr>
        <?php
        if ($day=="Sunday"){
        echo"Holiday";
       }
       elseif($rainyday=="Yes"){
        echo"Rainy day";
       }
       elseif($day=="Saturday"){
        echo"PTA";
       }
       else{
        echo"School is open";
       }
       ?>
       
       
        
    </body>
    </html>

