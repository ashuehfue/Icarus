<?php
require_once 'db.php';

echo "<h2>Customer Accounts in Database</h2>";

$result = $conn->query("SELECT id, full_name, username, email, role, created_at FROM users WHERE role = 'user'");

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr style='background:#db72b0;color:white;'>
            <th>ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created At</th>
           </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['full_name']}</td>";
        echo "<td>{$row['username']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['role']}</td>";
        echo "<td>{$row['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ No customer accounts found in the database!<br>";
    echo "Please create a customer account using signup.php first.";
}

// Also show total users
$total = $conn->query("SELECT COUNT(*) as total FROM users");
$total_row = $total->fetch_assoc();
echo "<br><strong>Total users in database:</strong> " . $total_row['total'];

$conn->close();
?>