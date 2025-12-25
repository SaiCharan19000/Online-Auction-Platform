<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $itemName = $_POST['itemName'];
    $itemDescription = $_POST['itemDescription'];
    $startingBid = $_POST['startingBid'];
    $itemCategory = $_POST['itemCategory'];
    $sellerAddress = $_POST['sellerAddress'];
    $sellerPhone = $_POST['sellerPhone'];

    // Set the target directory
    $target_dir = "uploads/";

    // Check if the uploads directory exists, if not, create it
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($_FILES["itemImage"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is an actual image or fake image
    $check = getimagesize($_FILES["itemImage"]["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["itemImage"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif") {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["itemImage"]["tmp_name"], $target_file)) {
            // Database connection
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "auction_platform";

            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // SQL query to insert data
            $sql = "INSERT INTO sellers (itemName, itemDescription, startingBid, itemCategory, sellerAddress, sellerPhone, itemImage)
                    VALUES ('$itemName', '$itemDescription', '$startingBid', '$itemCategory', '$sellerAddress', '$sellerPhone', '$target_file')";

            if ($conn->query($sql) === TRUE) {
                // Redirect to OAP.php
                header("Location: OAP.php");
                exit(); // Ensure no further code is executed
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }

            $conn->close();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}
?>
