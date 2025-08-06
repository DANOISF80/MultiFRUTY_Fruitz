
<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "mfruitysz";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $name = $_POST['Name_and_Surname'];
    $phone = $_POST['Phone_Number'];
    $address = $_POST['Address'];
    $card_number = $_POST['Card_number'];
    $expiry_month = $_POST['mm'];
    $expiry_year = $_POST['yyyy'];
    $cvv = $_POST['cvv'];

    // Insert data into database
    $sql = "INSERT INTO paybill (Name_and_Surname, Phone_Number, Address, Card_Number, mm, yyyy, CVV)
    VALUES ('$Name_and_Surname', '$Phone_Number', '$Address', '$Card_Number', '$mm', '$yyyy', '$CVV')";

    if ($conn->query($sql) === TRUE) {

        echo "<script>alert('Checkout complete');</script>";

        echo "<script>window.setTimeout(function(){ window.location.href = 'index.html'; }, 1000);</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
?>