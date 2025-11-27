<?php
$candies = 5;
$price = 50; // price per candy
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Candy Checkout</title>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <h2>Candy Receipt:</h2>
    <p>
        <?php  
        do {
            echo $candies;
            echo ' candies cost Php ';
            echo $candies * $price;
            echo '<br>';
            $candies--;
        } while ($candies > 0);
        ?>  
    </p>

</body>
<footer>
    <?php include 'includes/footer.php'; ?>
</footer>
</html>
