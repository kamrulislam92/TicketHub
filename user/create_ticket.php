<?php
session_start();
include "../config/database.php";
include "../includes/auth_check.php";

$user_id = $_SESSION['user_id'];

$message = "";

if(isset($_POST['submit'])){

    // STEP 1: form data collect
    $subject = $_POST['subject'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];

    // STEP 2: generate ticket number
    $ticket_number = "TKT-" . rand(100000,999999);

    // STEP 3: insert ticket
    $sql = "INSERT INTO tickets 
    (ticket_number,user_id,subject,description,priority,status)
    VALUES 
    ('$ticket_number','$user_id','$subject','$description','$priority','open')";

    if(mysqli_query($conn,$sql)){

        $message = "Ticket Created Successfully!";
    }else{
        $message = "Something went wrong!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Ticket - TicketHub</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
}

/* SIDEBAR */
.sidebar{
    width:220px;
    height:100vh;
    background:#2c3e50;
    position:fixed;
    padding-top:20px;
}

.sidebar h2{
    color:white;
    text-align:center;
}

.sidebar a{
    display:block;
    color:white;
    padding:12px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#34495e;
}

/* MAIN */
.main{
    margin-left:220px;
    padding:20px;
}

.box{
    background:white;
    padding:20px;
    width:500px;
    border-radius:10px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}

input,textarea,select{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    padding:10px;
    background:#3498db;
    color:white;
    border:none;
    width:100%;
    cursor:pointer;
}

.success{
    color:green;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>TicketHub</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="create_ticket.php">➕ Create Ticket</a>
    <a href="my_tickets.php">📄 My Tickets</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2>Create New Ticket</h2>

<?php if($message != "") echo "<p class='success'>$message</p>"; ?>

<div class="box">

<form method="POST">

    <label>Subject</label>
    <input type="text" name="subject" required>

    <label>Description</label>
    <textarea name="description" rows="5" required></textarea>

    <label>Priority</label>
    <select name="priority">
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
        <option value="critical">Critical</option>
    </select>

    <button name="submit">Create Ticket</button>

</form>

</div>

</div>

</body>
</html>