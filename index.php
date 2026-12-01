<?php require 'header.php'?>
<?php 

$username = 'Chanty';
$pagbati = "Perhaps, a treat ".$username;
$offer = ['Choco Cookies', 5, 70, 60];
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>COOKIE WOOKIE</title>
</head>
<body>
    <p class="opening">'TIS THE SEASON FOR SOME COOKIES ~ </p>

    <p class="pagbati"><?= $pagbati ?></p>
    <div class="outside"></div>
    <div class="inside">
       <?php echo "SAVE P$saving"?>
    </div>
    
     <p class="desc">Grab 5 Choco Cookies for a limited offer of P300 ONLY! Promo runs December 1, 2026 to December 31, 2026.</p>
</body>
</html>

<?php require 'footer.php'?>