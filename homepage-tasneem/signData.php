<?php
include "connection.php";
?>
<html>
    <body>

<?php 
    include_once('../includes/functions.php');
    ob_start();
    //include_once('../includes/header.php');
    include_once("../includes/loginHeader.php");
    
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
            $formEmail    = $_POST['email'];
            $formPassword = $_POST['password'];

            //Check if user credentials are correct or not 
            $userFound = false;
           /* $users = file("../data/users.txt");
          
            foreach($users as $userData) {
                $userDataArray = explode("|", $userData);
                $userEmail = $userDataArray[0];
                $userPass = $userDataArray[1];

                $newUserDataArray          = [];
                $newUserDataArray['email']          = $userDataArray[0];
                $newUserDataArray['password']       = $userDataArray[1];
                $newUserDataArray['fullName']       = $userDataArray[2];
                $newUserDataArray['age']            = $userDataArray[3];*/
                /*$newUserDataArray['school']     = $userDataArray[4];
                $newUserDataArray['countryBox'] = $userDataArray[5];
                $newUserDataArray['countryBox']        = $userDataArray[6];*/
                $count=0;
                $res = mysqli_query($link, "select* from registration where email='$formEmail' && password='$formPassword'");
                $count=mysqli_num_rows($res);
                

                if($count==0 && $userFound === false ) { //Correct login data - add session elements
                    failureMessage("Oops, False login credentials. Please try again. <br> You will be redirected to login page in 5 seconds");
                    redirectTo("homePage.php", 5);
                   // ob_end_flush();
                   // break;
                } else { //This is not the user  
                    $userFound = true ;
                    $_SESSION['userLogged']       = true;
                    //$_SESSION['loggedInUserData'] = $newUserDataArray;


                    successMessage("Logged in successfully <br> You will be redirected to your profile in 5 seconds");
                    redirectTo("../information-page/index.php", 5);
                }
            //}
        

            //No matches found
           /* if($userFound === false) { //No matches found
              
            }*/
            
        ?>

    
        </div>



        
<?php 
    include_once("../includes/footer.php");
?>

