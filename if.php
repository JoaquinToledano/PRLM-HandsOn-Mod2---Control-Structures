<?php 
$pageTitle = "Contact Us"; 
$storeOpen = true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title><?= $pageTitle ?></title>
</head>
<body>

<?php include 'includes/header.php'; ?>

<h2>Contact Us</h2>

<p>If you have any questions about our store or your order, feel free to reach out!</p>

<?php if ($storeOpen): ?>
    <p>Our store is currently <strong>OPEN</strong>. You can contact us anytime!</p>
<?php else: ?>
    <p>Our store is currently <strong>CLOSED</strong>. Please contact us during business hours.</p>
<?php endif; ?>

<ul>
    <li>Email: support@candystore.com</li>
    <li>Phone: 0912-345-6789</li>
    <li>Location: Manila, Philippines</li>
</ul>

<?php include 'includes/footer.php'; ?>

</body>
</html>
