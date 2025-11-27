<?php
$amount = 5;

if ($amount <= 2) {
    $message = 'Thank you for buying candies at our store!';
} 
if ($amount <= 3) {
    $message = 'Enjoy the 25% discount coupon. Thank you for buying candies at our store! Proceed to checkout';
}
else {
    $message = 'Enjoy the 40% discount coupon. Thank you for buying candies at our store! Proceed to checkout';
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Cart</title>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <h2><img src="img/cart1.png" width="25px"> Amount of candies in cart: <?= $amount; ?></h2>
    <p><?= $message ?></p>

</body>
<footer>
    <?php include 'includes/footer.php'; ?>
</footer>
</html>
