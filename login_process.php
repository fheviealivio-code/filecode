<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">iRequestDologon</div>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="request.php">Request</a></li>
        <li><a href="payment.php">Payment</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<?php
session_start();
$_SESSION['username'] = "Test User";
header("Location: dashboard.php");
exit();

