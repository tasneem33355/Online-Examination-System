
<?php
include "../homepage-tasneem/connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>adminLog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>
<body style=" background-color: #101827 ; color: white;  text-align: center; padding-top: 50px;">
    

    <div id="cont">
        
            <h2>Admin Login</h2>
            <form action="AdminLogSave.php" method="post" name='form1'>
                
                <div >
                    Email Address 
                    <input class="inputGroup" type="text" name="email" id="email" required>
                </div>
        
                <div >
                    Password
                    <input class="inputGroup"  type="password" name="password" id="password" required>
                </div>
        
                <button id="button" type="submit" name="submit1" class="btn btn-light" >Login</button>
                  <br>
                  <br>
                <div class="alert alert-danger" style="display: none">
                  <strong>Invalid!</strong> Invalid Username or password.
                </div>
            </form>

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
  


.inputGroup{
   height: 58px;
   width: 100%;
   padding: 0 13px;
   font-size: 15px;
   margin-bottom: 1.1rem;
   border: 1px solid #000000;
   border-radius: 6px;
   outline: none;
   
 }

 .inputGroup:focus{
   box-shadow: 0 1px 0 rgba(0,0,0,0.2);
 }

#button{
  color: black;
  background: white;
  font-size: 1.1rem;
  font-weight: 480;
  letter-spacing: 1px;
  margin-top: 1.5rem;
  cursor: pointer;
  transition: 0.4s;
}

#button:hover{
  background: #090a0a;
}

 </style>

        </body>
</html>