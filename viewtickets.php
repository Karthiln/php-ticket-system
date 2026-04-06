<?php
session_start();

//print_r($_SESSION);
//if(!isset($_SESSION['user_id']));{
//    header("Location: login.php");
 //   exit();
//}
include 'db.php';
if (isset($_GET['id'])){
    $ticket_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM tickets WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $ticket_id, $user_id );
    $stmt->execute();

    $result = $stmt->get_result();
    $ticket = $result->fetch_assoc();
}
?>
<h2>Ticket Details</h2>
<?php if($ticket) {?>
    <p><strong>Subject:</strong><?php echo $ticket['subject']; ?></p>
    <p><strong>Description:</strong><?php echo $ticket['description']; ?></p>
    <p><strong>Priority:</strong><?php echo $ticket['priority']; ?></p>
    <img src="uploads/<?php echo $ticket['image'];?>" width="600">
<?php } else {?>
    <p>Ticket not found</p>   
<?php }?>

<a href="dashboard.php">Back</a>
   
