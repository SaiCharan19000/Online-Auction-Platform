<?php
// Start session
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'auction_platform');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch seller items
$sql = "SELECT itemName, itemDescription, startingBid, itemCategory, sellerAddress, sellerPhone, itemImage FROM sellers";
$result = $conn->query($sql);

// Fetch auction of the week (highest bid amount)
$auctionOfTheWeekSql = "SELECT itemName, itemDescription, startingBid, itemImage FROM sellers ORDER BY startingBid DESC LIMIT 1";
$auctionResult = $conn->query($auctionOfTheWeekSql);
$auctionOfTheWeek = $auctionResult->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="C:\Users\DIP LAB\Desktop\OAP\LOGO.JPEG">
    <title>Online Auction Platform</title>
    <style>
        /* Basic styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: white;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #007bff;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        header h1 {
            margin: 0;
            padding-bottom: 25px;
        }

        .user-profile {
            position: relative;
            display: inline-block;
            text-align: center;
        }

        .user-profile img {
            border-radius: 50%;
            width: 40px;
            height: 40px;
            vertical-align: middle;
        }

        .user-profile span {
            display: block;
            margin-top: 5px;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
            right: 0;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #ddd;
        }

        .user-profile:hover .dropdown-content {
            display: block;
        }

        .content {
            display: flex;
            flex: 1;
            padding: 20px;
            flex-wrap: wrap;
        }

        .main-content {
            flex: 3;
            order: 2;
        }

        .sidebar {
            flex: 1;
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            order: 1;
            margin-right: 20px;
            margin-bottom: 20px;
        }

        .sidebar h2 {
            margin-top: 0;
            color: #007bff;
            font-size: 24px;
        }

        .sidebar img {
            width: 100%;
            height: auto;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .sidebar p {
            margin-bottom: 10px;
            font-size: 16px;
        }

        .sidebar button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .sidebar button:hover {
            background-color: #0056b3;
        }

        .auction-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin: 20px;
            width: calc(100% - 40px);
            max-width: 300px;
            text-align: center;
        }

        .card h2 {
            margin-top: 0;
            color: #007bff;
            font-size: 24px;
        }

        .card p {
            margin-bottom: 10px;
            font-size: 16px;
        }

        .card img {
            width: 100%;
            height: auto;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .card button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .card button:hover {
            background-color: #0056b3;
        }

        footer {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 20px 0;
            width: 100%;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            border-radius: 5px;
            width: 50%;
            text-align: center;
        }

        .modal-content p {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .modal-content input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
            box-sizing: border-box;
        }

        .modal-content button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .modal-content button:hover {
            background-color: #0056b3;
        }

        /* Responsive styles */
        @media (max-width: 480px) {
            .card {
                width: calc(100% - 40px);
            }
        }

        @media (min-width: 481px) and (max-width: 768px) {
            .card {
                width: calc(50% - 40px);
            }
        }

        @media (min-width: 769px) {
            .card {
                width: calc(33.33% - 40px);
            }
        }
    </style>
</head>
<body>
    <header>
        <h1><img src="https://media.istockphoto.com/id/1471421255/vector/auction-hammer-gavel-symbol-flat-icon-long-shadow-design-blue-background.jpg?b=1&s=170x170&k=20&c=LIyHlUzJca1BMH4Wq7zSuKkGHWmYfmhZsZk5_o2D2qs=" alt="Auction Hammer Icon" style="width: 100px; height: 100px; border-radius: 50%; padding-top:20px;"> Online Auction Platform</h1>
        <div class="user-profile">
            <span>User Name</span>
            <div class="dropdown-content">
                <a href="login.html">Logout</a>
                <a href="seller.html">Sell</a>
            </div>
        </div>
    </header>
    
    <div class="content">
        <div class="sidebar">
            <h2>Auction of the Week</h2>
            <?php if ($auctionOfTheWeek) { ?>
                <img src="<?php echo htmlspecialchars($auctionOfTheWeek['itemImage']); ?>" alt="Auction of the Week Image">
                <p><strong><?php echo htmlspecialchars($auctionOfTheWeek['itemName']); ?></strong></p>
                <p>Starting Bid: $<?php echo htmlspecialchars($auctionOfTheWeek['startingBid']); ?></p>
                <p><?php echo htmlspecialchars($auctionOfTheWeek['itemDescription']); ?></p>
                <button onclick="openModal('<?php echo htmlspecialchars($auctionOfTheWeek['itemName']); ?>', <?php echo $auctionOfTheWeek['startingBid']; ?>, '<?php echo htmlspecialchars($auctionOfTheWeek['itemDescription']); ?>', '<?php echo htmlspecialchars($auctionOfTheWeek['itemImage']); ?>')">Place Bid</button>
            <?php } else { ?>
                <p>No auction of the week available.</p>
            <?php } ?>
        </div>

        <div class="main-content">
            <div class="auction-list">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='card'>";
                        echo "<h2>" . htmlspecialchars($row['itemName']) . "</h2>";
                        echo "<p>" . htmlspecialchars($row['itemDescription']) . "</p>";
                        echo "<img src='" . htmlspecialchars($row['itemImage']) . "' alt='Item Image'>";
                        echo "<button onclick=\"openModal('" . htmlspecialchars($row['itemName']) . "', " . $row['startingBid'] . ", '" . htmlspecialchars($row['itemDescription']) . "', '" . htmlspecialchars($row['itemImage']) . "')\">Place Bid</button>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No items available for auction.</p>";
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <p>Are you sure you want to place a bid on <span id="modal-item-name"></span>?</p>
            <input type="hidden" id="currentBidValue">
            <p id="modal-item-description"></p>
            <img id="modal-item-image" src="" alt="Item Image" style="width: 100%; height: auto; border-radius: 5px; margin-bottom: 20px;">
            <input type="number" id="bidAmount" placeholder="Enter your bid amount" min="1">
            <button onclick="submitBid()">Submit Bid</button>
            <button onclick="closeModal()">Cancel</button>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Online Auction Platform. All rights reserved.</p>
    </footer>

    <script>
        // Function to open the confirmation modal
        function openModal(itemName, startingBid, description, image) {
            document.getElementById('modal-item-name').textContent = itemName;
            document.getElementById('currentBidValue').value = startingBid;
            document.getElementById('modal-item-description').textContent = description;
            document.getElementById('modal-item-image').src = image;
            document.getElementById('myModal').style.display = "block";
        }

        // Function to close the confirmation modal
        function closeModal() {
            document.getElementById('myModal').style.display = "none";
            document.getElementById('bidAmount').value = '';
        }

        // Function to submit the bid
        function submitBid() {
            var bidAmount = document.getElementById('bidAmount').value;
            var currentBid = document.getElementById('currentBidValue').value;
            
            if (bidAmount && bidAmount >= currentBid) {
                alert("Bid placed successfully!");
                closeModal();
            } else {
                alert("Please enter a valid bid amount.");
            }
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('myModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>
