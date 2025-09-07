
<?php
include "../homepage-tasneem/connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style=" background-color: #101827 ; color: white;  text-align: center; padding-top: 50px;">
<div id="cont">
<?php 
    include_once('../includes/functions.php');

    if(adminIsLogged() === false) {
        //Not logged in - redirect to admin login page 
        redirectTo("AdminLog.php", 0);
    }


            //Receive form data 
           /* $formEmail    = $_POST['email'];
            $formPassword = $_POST['password'];*/

            $count=0;
            $formEmail    =mysqli_real_escape_string($link,$_POST['email']) ;
            $formPassword =mysqli_real_escape_string($link,$_POST['password']) ;

            $res=mysqli_query($link,"select* from admin_login where username='$formEmail' && password='$formPassword'");
            $count=mysqli_num_rows($res);

            //Check if user credentials are correct or not 
            if( $count==0 ) { //Correct login data - add session elements
                failureMessage("Oops, False login credentials. Please try again. <br> You will be redirected to login page in 5 seconds");
                redirectTo("AdminLog.php", 5);

               
            } else { //This is not the user
                $_SESSION['adminLogged']       = true;

                successMessage("Logged in successfully <br> You will be redirected to admin home in 5 seconds");
                redirectTo("admin.php", 5);

                
            }

?>

</div>

    <style>
   


   #cont {
   position: absolute;
   height: 500px; 
   top: 50%;
   left: 50%;
   transform: translate(-50%,-50%);
   width: 500px;
   border-radius: 7px;
   backdrop-filter: blur(8px);
   -webkit-backdrop-filter: blur(8px);
   
   }
  </style>
  </body>
  </html>







       