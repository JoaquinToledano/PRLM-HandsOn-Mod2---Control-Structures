<?php
$flv = $_GET['flv'] ?? 'choco';

switch ($flv) {

    case 'choco':
        $msg = 'Chocolate candy picked. Good choice.';
        break;

    case 'straw':
        $msg = 'Strawberry… kinda tangy but people like it.';
        break;

    case 'minty':
        $msg = 'Mint candy selected. Fresh breath and all that.';
        break;

    case 'caram':
        $msg = 'Caramel today? alright—sweet and sticky.';
        break;

    default:
        $msg = 'Not sure what flavor that is. Pick one that actually exists.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candy Flavor</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<h2>Candy Flavor</h2>

<p>Flavor code: <strong><?= $flv ?></strong></p>
<p><?= $msg ?></p>

<?php include 'includes/footer.php'; ?>

</body>
</html>
