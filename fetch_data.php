<?php
$conn = new mysqli("localhost", "root", "", "auction_platform");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT itemName, itemDescription, startingBid, itemCategory, sellerAddress, sellerPhone, itemImage FROM sellers";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<div>";
        echo "<h2>" . $row['itemName'] . "</h2>";
        echo "<p>" . $row['itemDescription'] . "</p>";
        echo "<p>Starting Bid: " . $row['startingBid'] . "</p>";
        echo "<p>Category: " . $row['itemCategory'] . "</p>";
        echo "<p>Address: " . $row['sellerAddress'] . "</p>";
        echo "<p>Phone: " . $row['sellerPhone'] . "</p>";
        echo "<img src='" . $row['itemImage'] . "' alt='Item Image' style='width:200px;height:200px;'/>";
        echo "</div><hr/>";
    }
} else {
    echo "0 results";
}

$conn->close();
?>
