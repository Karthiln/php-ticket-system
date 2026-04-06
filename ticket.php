<?php
session_start();
if(!isset ($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
include 'db.php';
if(isset($_POST['submit'])){
    $user_id = $_SESSION['user_id'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];
    $imageName =$_FILES['image']['name'];
    $tempName =$_FILES['image'] ['tmp_name'];
    move_uploaded_file($tempName,"uploads/".$imageName);

    $sql ="INSERT INTO tickets(user_id, subject, description, priority, status, created_at,image)
           VALUES ('$user_id', '$subject', '$description', '$priority', 'Open', NOW(),'$imageName')";
           if (mysqli_query($conn, $sql)){
            header("Location: dashboard.php");
            exit();
           } else{
            echo "Error:". mysqli_error($conn);
           }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Ticket</title>
</head>
<body>
    <h1>Create New Ticket</h1>
    <form method="post" action="" enctype="multipart/form-data">
        <label>img.ss:</label>
        <input type="file" name="image"><br><br>
        <label>Subject:</label><br><br>
        <input type="text" name="subject" required><br><br>
    
        <label>Description:</label><br>
        <textarea name="description" required></textarea><br><br>


        <label>Priority:</label><br><br>
        <select name="priority" required> 
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
        <select><br><br>
         
       <button type="submit" name="submit">Submit Ticket</button>
    </form>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>