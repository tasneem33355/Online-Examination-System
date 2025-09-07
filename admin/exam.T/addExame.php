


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
            <label >Exame-Name</label>
            <input type="text" class="form-control" id="exampleInputEmail1" placeholder="enter exame-Name" name="Exame-Name" autocomplete="off">
        </div>
        <div class="mb-3">
            <label >exame timer</label>
            <input type="text" class="form-control" id="exampleInputEmail1" placeholder="exame timer " name="time" autocomplete="off">
        </div>
        <div class="mb-3">
            <label>number of queston</label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="enter the number of queston" name="number" autocomplete="off">
        </div>
        <div class="mb-3">
            <label>subject</label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="subject" name="subject" autocomplete="off">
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
$filePath = "exams.txt"; 
$lines = count(file($filePath));

if(isset($_POST['Submit'])){
    $Exame = $_POST['Exame-Name'];
    $time =$_POST['time'];
    $number = $_POST['number'];
    $subject = $_POST['subject'];

    $handle = fopen("exams.txt", 'a');
    if(fwrite($handle, "$Exame|$time|$number|$subject\n")) {
       //ECHO "Your data has been successfully saved <br>";
       header('location:../exam.php');
       ECHO "<br>";
       $lines++ ;
    } else {
        ECHO "Ooops, An error occured <br>";
    }

    fclose($handle);  

    
        
    }  
?>

