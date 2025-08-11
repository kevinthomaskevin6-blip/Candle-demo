<?php
include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:user_login.php'); // Redirect to login if user is not logged in
   exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $candle_size = $_POST['candle_size'];
    $candle_scent = $_POST['candle_scent'];
    $candle_color = $_POST['candle_color'];
    $total_price = $_POST['total_price'];

    // Validate the inputs
    if (!empty($candle_size) && !empty($candle_scent) && !empty($candle_color) && !empty($total_price)) {
        try {
            // Insert into the customize table
            $insert_query = $conn->prepare("INSERT INTO customize (user_id, candle_size, candle_scent, candle_color, total_price) VALUES (:user_id, :candle_size, :candle_scent, :candle_color, :total_price)");
            $insert_query->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $insert_query->bindParam(':candle_size', $candle_size, PDO::PARAM_STR);
            $insert_query->bindParam(':candle_scent', $candle_scent, PDO::PARAM_STR);
            $insert_query->bindParam(':candle_color', $candle_color, PDO::PARAM_STR);
            $insert_query->bindParam(':total_price', $total_price, PDO::PARAM_INT);
            
            if ($insert_query->execute()) {
                echo "<script>alert('Order placed successfully!'); window.location.href='shop.php';</script>";
            } else {
                echo "<script>alert('Failed to place the order. Please try again.'); window.location.href='shop.php';</script>";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "<script>alert('Please fill all fields.'); window.location.href='shop.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shop - Customize Your Candle</title>
   
   <!-- Font Awesome CDN Link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS File Link -->
   <link rel="stylesheet" href="css/home.css">
   
   <style>
       body {
           font-family: 'Arial', sans-serif;
           background-color: #f0f0f5;
           margin: 0;
           padding: 0;
       }

       .container {
           max-width: 600px;
           margin: auto;
           background: white;
           padding: 30px;
           border-radius: 12px;
           margin-top: 70px;
           box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
       }

       h1, h2 {
           text-align: center;
           color: #333;
       }

       .customization-section {
           margin: 20px 0;
       }

       label {
           display: block;
           margin-bottom: 5px;
           font-weight: bold;
       }

       select, input[type="color"] {
           width: 100%;
           padding: 10px;
           margin-top: 5px;
           border: 1px solid #ccc;
           border-radius: 5px;
           font-size: 16px;
       }

       input[type="color"] {
           height: 50px; /* Increase height for a broader look */
       }

       .candle-preview {
           width: 100px;
           height: 160px; /* Default size (medium) */
           margin: 20px auto;
           background-color: #ffcc00; /* Default candle color */
           position: relative;
           border-radius: 20px; /* Make it look like a cylinder */
           box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
           display: flex;
           align-items: flex-end;
           justify-content: center;
           transition: width 0.3s ease, height 0.3s ease, background-color 0.3s ease;
       }

       .wick {
           width: 3px;
           height: 40px;
           background-color: #333;
           position: absolute;
           top: 5px;
           z-index: 10;
           animation: wiggle 1.5s infinite ease-in-out;
       }

       .flame {
           position: absolute;
           top: -10px;
           width: 15px;
           height: 25px;
           background: radial-gradient(ellipse at center, #ff6600 0%, #ff3300 50%, #ff0000 100%);
           border-radius: 50%;
           animation: flicker 0.5s infinite alternate;
           transform-origin: bottom;
       }

       @keyframes wiggle {
           0% { transform: rotate(0deg); }
           50% { transform: rotate(2deg); }
           100% { transform: rotate(-2deg); }
       }

       @keyframes flicker {
           0% { opacity: 1; transform: scaleY(1); }
           100% { opacity: 0.8; transform: scaleY(1.2); }
       }

       .price-display {
           text-align: center;
           font-size: 20px;
           margin-top: 20px;
           color: #e67e22;
           font-weight: bold;
       }

       .button {
           display: block;
           width: 100%;
           padding: 10px;
           margin-top: 20px;
           background-color: #e67e22;
           color: white;
           border: none;
           border-radius: 5px;
           font-size: 16px;
           cursor: pointer;
           transition: background 0.3s;
       }

       .button:hover {
           background-color: #d95d00;
       }
   </style>
</head>
<body>

<?php include 'components/user_header.php'; ?>

    <div class="container">
        <h1>Customize Your Candle</h1>
        <form action="customize.php" method="POST">
            <div class="customization-section">
                <label for="candle-size">Choose Size:</label>
                <select id="candle-size" name="candle_size" required>
                    <option value="small" data-price="70">Small - Rs.70</option>
                    <option value="medium" data-price="100">Medium - Rs.100</option>
                    <option value="large" data-price="150">Large - Rs.150</option>
                </select>
            </div>

            <div class="customization-section">
                <label for="candle-scent">Choose Scent:</label>
                <select id="candle-scent" name="candle_scent" required>
                    <option value="vanilla" data-price="20">Vanilla - Rs.20</option>
                    <option value="lavender" data-price="70">Lavender - Rs.70</option>
                    <option value="rose" data-price="90">Rose - Rs.90</option>
                    <option value="ocean" data-price="80">Ocean - Rs.80</option>
                </select>
            </div>

            <div class="customization-section">
                <label for="candle-color">Choose Color:</label>
                <input type="color" id="candle-color" name="candle_color" value="#ffcc00">
            </div>

            <div class="preview">
                <h2>Your Candle Preview:</h2>
                <div id="candle-preview" class="candle-preview">
                    <div class="wick">
                        <div class="flame"></div>
                    </div>
                </div>
                <div class="price-display" id="price-display">Rs.0</div>
            </div>

            <input type="hidden" id="total-price" name="total_price" value="0">
            <button type="submit" class="button" id="order-button">Order Now</button>
        </form>
    </div>

    <script>
        const sizeSelect = document.getElementById('candle-size');
        const scentSelect = document.getElementById('candle-scent');
        const colorInput = document.getElementById('candle-color');
        const candlePreview = document.getElementById('candle-preview');
        const priceDisplay = document.getElementById('price-display');
        const totalPriceInput = document.getElementById('total-price');

        function updatePreview() {
            const selectedSize = sizeSelect.value;
            const selectedScent = scentSelect.value;
            const selectedColor = colorInput.value;

            candlePreview.style.backgroundColor = selectedColor;

            // Adjust candle size based on the selected size
            if (selectedSize === 'small') {
                candlePreview.style.height = '120px';
                candlePreview.style.width = '60px';
            } else if (selectedSize === 'medium') {
                candlePreview.style.height = '160px';
                candlePreview.style.width = '80px';
            } else {
                candlePreview.style.height = '200px';
                candlePreview.style.width = '100px';
            }

            const sizePrice = parseFloat(sizeSelect.options[sizeSelect.selectedIndex].dataset.price);
            const scentPrice = parseFloat(scentSelect.options[scentSelect.selectedIndex].dataset.price);
            const totalPrice = sizePrice + scentPrice;

            priceDisplay.textContent = `Rs.${totalPrice}`;
            totalPriceInput.value = totalPrice; // Set hidden input value
        }

        sizeSelect.addEventListener('change', updatePreview);
        scentSelect.addEventListener('change', updatePreview);
        colorInput.addEventListener('input', updatePreview);

        // Initial preview update
        updatePreview();
    </script>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
