<?php

    $id = $_GET['deleteid'];    // Number of the line we are deleting
    $file_out = file("exams.txt"); // Read the whole file into an array
    //Delete the recorded line
    unset($file_out[$id]);

    //Recorded in a file
    file_put_contents("exams.txt", implode("", $file_out));
//}
?>