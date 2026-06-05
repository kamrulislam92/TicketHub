<?php
session_start();


include "../config/database.php";
include "../includes/auth_check.php";

// user id
$user_id = $_SESSION['user_id'];

// total tickets
$total = mysqli_query($conn,"SELECT COUNT(*) as total FROM tickets WHERE user_id='$user_id'");
$total = mysqli_fetch_assoc($total)['total'];

// open tickets
$open = mysqli_query($conn,"SELECT COUNT(*) as total FROM tickets WHERE user_id='$user_id' AND status='open'");
$open = mysqli_fetch_assoc($open)['total'];

// closed tickets
$closed = mysqli_query($conn,"SELECT COUNT(*) as total FROM tickets WHERE user_id='$user_id' AND status='closed'");
$closed = mysqli_fetch_assoc($closed)['total'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - TicketHub</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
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

/* CARDS */
.card-container{
    display:flex;
    gap:20px;
}

.card{
    flex:1;
    padding:20px;
    border-radius:10px;
    color:white;
    box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}

.blue{background:#3498db;}
.green{background:#2ecc71;}
.red{background:#e74c3c;}

.topbar{
    background:white;
    padding:15px;
    margin-bottom:20px;
    border-radius:10px;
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

    <div class="topbar">
        <h3>Welcome, <?php echo $_SESSION['name']; ?> 👋</h3>
    </div>

    <div class="card-container">

        <div class="card blue">
            <h3>Total Tickets</h3>
            <h2><?php echo $total; ?></h2>
        </div>

        <div class="card green">
            <h3>Open Tickets</h3>
            <h2><?php echo $open; ?></h2>
        </div>

        <div class="card red">
            <h3>Closed Tickets</h3>
            <h2><?php echo $closed; ?></h2>
        </div>

    </div>

</div>

</body>
</html>