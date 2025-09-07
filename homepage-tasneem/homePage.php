<?php
include "connection.php";
?>
<?php 
    include_once('../includes/functions.php');
    include_once("../includes/loginHeader.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>homePage</title>
  <!--Custom CSS File-->
  <link rel="stylesheet" href="homePage.css">
  <link rel="stylesheet" href="../includes/include.css">
</head>

<body>
    <!-- Header -->
    <!--header>
        <table border="0" becolor="black"  width="100%" height="60"  >
            <tr>
                <td width="120px" >
                    <img src="logo.jpg" alt="logo"  id="img">
                </td>

                <td align="right">
                    <ul id="navLinks">
                        <li>about</li>
                        <li>ourExams</li>
                        <li>Contact Us </li>
                    </ul>
                    
                </td>
            </tr>
        </table>
    </header-->

    <!--sign in-->
  
    <div class="cont">   
        <div class="container" id="Signin">
            <input type="checkbox" id="check" >
            <div class="login form">
                <h2>Sign-in</h2>
                <form action="signData.php" method="POST" name='form1'>
                    <input type="email" name="email" placeholder="Enter your email" required>
                    <input type="password" name="password" placeholder="Enter your password" required>
                    <input type="submit" name="Submit" class="button" value="Sign-in">
                </form>
            </div>
        </div>

        <!--sign up-->
        <div class="container" id="Signup">
            <input type="checkbox" id="check">
            <div class="login form">   
            <h2>Sign-up</h2>
            <form action="signUp.php" method="POST" name='form1' >
                <input type="text" placeholder="Enter your name" name="name" >
                <input type="text" placeholder="Enter your age" name="age" >
                <input type="text" placeholder="Name of school" name="school" >
                <input type="email" placeholder="Enter your email"  name="email2" >     
                <input type="password" placeholder="Create a password" name="password2" required>
                <input type="password" placeholder="Confirm your password" name="passwordC" required>
            
            <!--select name of education level-->
                <h3> Name of education level : </h3>
                <select name="NameEducationLevel">
                    <option value="0"></option>
                    <option value="pri">primary stage </option>
                    <option value="pre">preparatory stage</option>
                    <option value="sec">secondary stage</option>
                </select>
                <br>

            <!--select education level-->
                <h3> Education level : </h3>
                <select name="educationLevel">
                    <option value="0"></option>
                    <option value="fi">first grad</option>
                    <option value="sec">second grad</option>
                    <option value="ge">third grad</option>
                    <option value="ge">fourth grad</option>
                    <option value="ge">fifth grad</option>
                    <option value="ge">sixth grad</option>
                </select>
                
                <input type="submit" class="button" value="save" name='submit1'>
            </form>
            </div>
        </div>
    </div>
    <br>
    <br>
   
        <!-- Footer -->

    <!--footer>
        <a name="footer"></a>
        <hr>
        <p align="center" >
            
           Happy to have you join us
           <br>
        </p>

        
    </footer-->
    <hr color="black" size="4"/>
    <?php 
    include_once("../includes/footer.php");
?>

</body>
</html>