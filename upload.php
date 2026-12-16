<?php
require 'db.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    
    if (!empty($_FILES['assignment']['name'])) {
        $fileName = $_FILES['assignment']['name'];
        $tempName = $_FILES['assignment']['tmp_name'];
        
        $targetDir = "uploads/";
        
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); 
        }
        
        $targetPath = $targetDir . $fileName;
        
        if (move_uploaded_file($tempName, $targetPath)) {
            $status = "Submitted"; 
            
            $sql = "INSERT INTO submission (name, subject, filename, status) VALUES ('$name', '$subject', '$fileName', '$status')";
            
            mysqli_query($conn, $sql);
            
            header("Location: status.php");
            exit();
        } else {
            echo "Error: The file could not be saved on the server. <a href='Assignment_Submition.html'>Go back</a>";
        }
    } else {
        echo "Error: A file upload is compulsory! <a href='Assignment_Submition.html'>Go back</a>";
    }
}
?>