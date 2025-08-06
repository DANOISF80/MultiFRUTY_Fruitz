
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h2>Paybill</h2>
    <table>
        <tr>
            <th>Name and Surname</th>
            <th>Phone Number</th>
            <th>Address</th>
            <th>Card Number</th>
            <th>mm</th>
            <th>yyyy</th>
            <th>CVV</th>
        </tr>
        <?php
    // Connect to the database
    $servername = "localhost";
    $username = "root"; // Change to your MySQL username
    $password = ""; // Change to your MySQL password
    $dbname = "mfruitysz";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query payments table
    $sql = "SELECT Name_and_Surname, Phone_Number, Address, Card_Number, mm, yyyy, CVV FROM paybill";
    $result = $conn->query($sql);

    // Check for errors
    if (!$result) {
        die("Query failed: " . $conn->error);
    }
    // Counter for serial numbers
    $serialNumber = 1;

    // Check if there are any rows returned
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$serialNumber."</td>";
            echo "<td>".$row["Name_and_Surname"]."</td>";
            echo "<td>".$row["Phone_Number"]."</td>";
            echo "<td>".$row["Address"]."</td>";
            echo "<td>".$row["Card_Number"]."</td>";
            echo "<td>".$row["mm"]."</td>";
            echo "<td>".$row["yyyy"]."</td>";
            echo "<td>".$row["CVV"]."</td>";
            echo "</tr>";
            $serialNumber++; // Increment serial number for next row
        }
    } else {
        echo "<tr><td colspan='8'>No payments found</td></tr>";
    }
    $conn->close();
?>

    </table>
</body>
</html>
admin.php
Displaying admin.php.