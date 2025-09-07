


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
            <label >Question</label>
            <input type="text" class="form-control" id="exampleInputEmail1" placeholder="enter question" name="question" autocomplete="off">
        </div>
        <div class="mb-3">
            <label >Answer1</label>
            <input type="text" class="form-control" id="exampleInputEmail1" placeholder="enter answer1" name="answer1" autocomplete="off">
        </div>
        <div class="mb-3">
            <label>Answer2</label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="enter answer2" name="answer2" autocomplete="off">
        </div>
        <div class="mb-3">
            <label>Answer3</label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="enter answer3" name="answer3" autocomplete="off">
        </div>
        <div class="mb-3">
            <label>Answer4</label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="enter answer4" name="answer4" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-primary" name="Submit">Submit</button>
        </form>
    </div>
  </body>
</html>
<?php
//ini_set('display_errors', 0);
//ini_set('display_startup_errors', 0);
//error_reporting(-1);
$filePath = "questions.txt"; 
$lines = count(file($filePath));

if(isset($_POST['Submit'])){
    $question = $_POST['question'];
    $answer1 = $_POST['answer1'];
    $answer2 = $_POST['answer2'];
    $answer3 = $_POST['answer3'];
    $answer4 = $_POST['answer4'];

    $handle = fopen("questions.txt", 'a');
    if(fwrite($handle, " $question| $answer1| $answer2|$answer3|$answer4\n")) {
       //ECHO "Your data has been successfully saved <br>";
       header('location:../question.php');
       ECHO "<br>";
       $lines++ ;
    } else {
        ECHO "Ooops, An error occured <br>";
    }

    fclose($handle);  

    
        
    }  
?>

