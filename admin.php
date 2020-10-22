<?php
require_once("php/config.php");
?>

<!doctype html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo SITE_TITLE; ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css?v=<?php echo CSS_VERSION; ?>">
</head>

<body>
<div>
    <h1>Admin Area</h1>

    <table>
        <thead>
        <tr>
            <th colspan="6">Customer</th>
            <th colspan="7">Artwork</th>
        </tr>
        <tr>
            <th>Order No.</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Phone No.</th>
            <th>Email</th>
            <th>Address</th>
            <th>Artwork ID</th>
            <th>Name</th>
            <th>Date of Completion</th>
            <th>Width (mm)</th>
            <th>Height (mm)</th>
            <th>Price</th>
            <th>Description</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $artworkOrders = getArtworkOrders();

        if (count($artworkOrders) == 0) {
            ?>
            <tr><td colspan="7">No Orders Found</td></tr>
            <?php

        } else {
            foreach (getArtworkOrders() as $artworkOrder) {
                ?>
                <tr>
                    <td class="center"><?php echo $artworkOrder["ORDER_ID"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["F_NAME"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["S_NAME"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["PHONE_NUMBER"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["EMAIL"]; ?></td>
                    <td class="center"><?php echo formatAddress($artworkOrder); ?></td>
                    <td class="center"><?php echo $artworkOrder["ARTWORK_ID"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["NAME"]; ?></td>
                    <td class="center"><?php echo formatDate($artworkOrder["DATE_COMPLETION"]); ?></td>
                    <td class="center"><?php echo $artworkOrder["WIDTH"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["HEIGHT"]; ?></td>
                    <td class="center"><?php echo formatCurrency($artworkOrder["PRICE"]); ?></td>
                    <td><?php echo trimDescription($artworkOrder["DESCRIPTION"], 125); ?></td>
                </tr>
                <?php
            }
        }
        ?>
        </tbody>
    </table>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>