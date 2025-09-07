<?php 
    include_once('../includes/functions.php');
    ob_start();
    include_once('../includes/header.php');
    
?>
<?php
include "connection.php";
?>


<link rel="stylesheet" href="../includes/include.css">
        <h2 >
            Login
        </h2>
<br>
<br>
<br><br>
 <div class="quiz-app">

        <?php 

            //Receive form data 
            $fullName        = $_POST['name'];
            $age             = $_POST['age'];
            $schoolName      = $_POST['school'];
            $email           = $_POST['email2'];     
            $password        = $_POST['password2'];
            $confirmPassword = $_POST['passwordC'];
            $NameEducationLevel  = $_POST['NameEducationLevel'];   
            $educationLevel  = $_POST['educationLevel'];   
            

           /* if (isset($_POST["submit"])){
                $res = mysqli_query($link, "select* from registration where name = $_POST['name']") or die(mysqli_error($link));

            }*/

            //Validate form Data 
            $errorsArray = [];
            if(empty($fullName)) {
                $errorsArray['fullName'] = "Full name is required";
            }
            if(empty($password)) {
                $errorsArray['password'] = "Password field is required";
            }
            if(empty($confirmPassword)) {
                $errorsArray['confirmPassword'] = "Password Confirmation field is required";
            }
            if($confirmPassword != $password) {
                $errorsArray['confirmPassword2'] = "Password and Password Confirmation dont match";
            }

            //Save data to users.txt file && //Show response message
            if(count($errorsArray)>0) {
                $errorsText = implode("<br>", $errorsArray);
                failureMessage($errorsText);

            } else { 

                mysqli_query($link, "insert into registration values(NULL, '$email','$password','$fullName','$age','$schoolName')");

               /* $fh = fopen("../data/users.txt", "a");
                $userData = "$email|$password|$fullName|$age|$schoolName|$educationLevel\n";
                fwrite($fh, $userData);
                fclose($fh);*/

                successMessage("Your data has been successfully saved <br> You will be redirected to your profile in 5 seconds");
                redirectTo('../information-page/index.php', 5);
                /*ob_end_flush();*/
            }

            
        
        ?>

    
        </div>

      
<?php 
    include_once("../includes/footer.php");
?>

