<?php

    /*$linesArray = file("users.txt");
    $filePath = "users.txt"; 
    $lines = count(file($filePath)); 
    //for($i=1;$i<=$lines;){
        foreach($linesArray as $oneUserData) {
            $piecesArray = explode("|", $oneUserData);

            $firstName   = $piecesArray[0];
            $lastName    = $piecesArray[1];
            $email       = $piecesArray[2];
            $password    = $piecesArray[3]; 
            
           // $i++;
        }*/
   // }
    //if(isset($_GET['deleteid'])){


    $id = $_GET['deleteid'];    // Number of the line we are deleting
    $file_out = file("questions.txt"); // Read the whole file into an array
    //Delete the recorded line
    unset($file_out[$id]);

    //Recorded in a file
    file_put_contents("questions.txt", implode("", $file_out));
//}
?>