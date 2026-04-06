<?php
session_start();
include 'db.php';

// Get logged-in username
$username = $_SESSION['username'];

// Get user_id from users table
$userQuery = "SELECT id FROM users WHERE username = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("s", $username);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();
$user_id = $user['id'];

// Fetch tickets for this user
$query = "SELECT id, subject, priority, status, created_at
          FROM tickets 
          WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result()
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
    <h1 class="welcome">Welcome,<?php echo $username; ?>!</h1>
    <a class="create-link" href="/support_ticketsystem/ticket.php">Create Ticket</a><br>
    <a class="create-link1" href="/support_ticketsystem/index.html">Logout</a>
    <h2 class="your-tickets">Your Tickets:</h2  >
    <table class="tickets-table" border="1"  cellpadding = "10">
    <tr>
        <th>ID</th>
        <th>Subject</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Description</th>
        <th>Mobile Number</th>
    </tr>
     </div> 

    <?php
    $sql = "Select * From tickets where user_id =$user_id ORDER BY created_at ASC";
    $result = mysqli_query($conn, $sql);
   if ($result && mysqli_num_rows($result) > 0) {
    // Loop through every row in the result set
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . $row['id'] . "</td>
                <td>" . $row['subject'] . "</td>
                <td>" . $row['priority'] . "</td>
                <td>" . $row['status'] . "</td>
                <td>" . $row['created_at'] . "</td>
                <td>" . $row['description'] . "</td>
                <td>" . $row['mobile_no'] . "</td>
                <td><a href='/support_ticketsystem/viewtickets.php?id=" . $row['id'] . "' >view</a></td>
              </tr>";
    }
} else {
    // If no records found
    echo "<tr><td colspan='6' style='text-align: center; color: #000000;'>No tickets found</td></tr>";
}
    ?>
    </table>
</body>
</html>