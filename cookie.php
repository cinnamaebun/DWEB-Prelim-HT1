<?php require 'header.php'?>
<?php 

$user = 'Chanty';
$greet = 'Welcome';
$product = 'Choco Cookie';
$cost = 10;



$totals = [];
for ($i = 1; $i <= 15;$i++) {
    $subtotal = $cost * $i;
    $discount = ($cost / 100) * ($i * 4);
    $totals[$i] = $subtotal - $discount;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>COOKIE</title>
</head>

   
<body>
    <p class="pagbati"><?php if ($user) {
        echo "$greet, ". "$user";
    } ?></p>
    <h2 class="descpage2">COOKIE DISCOUNTS</h2>


    <table>
        <tr><th>Packs</th><th>Price</th></tr>
         <?php foreach ($totals as $quantity => $price) { ?>

        <tr>
            <td><?= $quantity ?> pack<?= ($quantity == 1) ? "" : "s"?></td>
            <td>P <?= number_format($price, 2) ?></td>
        </tr>
        <?php } ?>
        
    </table>    


</body>
</html>

<?php require 'footer.php'?>

