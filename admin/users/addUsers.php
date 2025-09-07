


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
  </head>
  <body>
    <div class="container my-5">
            <form method="POST">
        <div class="mb-3">
            <label >First-Name</label>
            <input type="text" class="form-control" id="exampleInputEmail1" placeholder="enter your first-name" name="First-Name" autocomplete="off">
        </div>
        <div class="mb-3">
            <label >age</label>
            <input type="text" class="form-control" id="exampleInputEmail1" placeholder="enter your age" name="age" autocomplete="off">
        </div>
        <div class="mb-3">
            <label>school-name</label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="enter your school" name="school" autocomplete="off">
        </div>
        <div class="mb-3">
            <label>email</label>
            <input type="email" class="form-control" id="exampleInputPassword1" placeholder="enter your email" name="email" autocomplete="off">
        </div>
        <div class="mb-3">
            <label>password</label>
            <input type="password" class="form-control" id="exampleInputPassword1" placeholder="enter your password" name="password" autocomplete="off">
        </div>
        <div class="mb-3">
            <label>educationLevel</label>
            <input type="educationLevel" class="form-control" id="exampleInputPassword1" placeholder="enter your educationLevel" name="educationLevel" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-primary" name="Submit">Submit</button>
        </form>
    </div>
  </body>
</html>
<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(-1);
$filePath = "users.txt"; 
$lines = count(file($filePath));

if(isset($_POST['Submit'])){
    $FirstName = $_POST['First-Name'];
    $age =$_POST['age'];
    $school = $_POST['school'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $educationLevel = $_POST['educationLevel'];

    $handle = fopen("users.txt", 'a');
    if(fwrite($handle, "$FirstName|$age|$school|$email|$password|$educationLevel\n")) {
       //ECHO "Your data has been successfully saved <br>";
       header('location:../admin.php');
       ECHO "<br>";
       $lines++ ;
    } else {
        ECHO "Ooops, An error occured <br>";
    }

    fclose($handle);  

    
        
    }  
?>

