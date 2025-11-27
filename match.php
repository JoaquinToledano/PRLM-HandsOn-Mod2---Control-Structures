<?php
$membership = 'Member';

$offer = match($membership){
    'Visitor' => 'Great to have you here! Sign up today and enjoy a cosmic 50% discount on your first treat.',
    'Member' => 'Welcome back, space explorer! Ready for another sweet mission?',
    default => 'Hello traveler! Join our galaxy crew for special candy rewards.'
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Home</title>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <h2>Welcome to Candy Galaxy — where every bite is an adventure!</h2>
    <p>Customer status (visitor/member): <?= $membership ?></p>
    <p><?= $offer ?></p>

</body>
<footer>
    <?php include 'includes/footer.php'; ?>
</footer>
</html>
