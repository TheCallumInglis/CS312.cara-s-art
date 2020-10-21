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
    <h1>Art Listings</h1>
    <p>View & Order our current listings</p>

    <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger" role="alert">
            Error: Failed to Submit Order (err-<?php echo $_GET['error'];?>)
        </div>
    <?php } ?>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Date of Completion</th>
                <th>Width (mm)</th>
                <th>Height (mm)</th>
                <th>Price</th>
                <th>Description</th>
                <th>Order</th>
            </tr>
        </thead>
        <tbody>
        <?php
            foreach (getArtwork() as $artwork) {
                ?>
                <tr>
                    <td class="center"><?php echo $artwork["NAME"]; ?></td>
                    <td class="center"><?php echo formatDate($artwork["DATE_COMPLETION"]); ?></td>
                    <td class="center"><?php echo $artwork["WIDTH"]; ?></td>
                    <td class="center"><?php echo $artwork["HEIGHT"]; ?></td>
                    <td class="center"><?php echo formatCurrency($artwork["PRICE"]); ?></td>
                    <td><?php echo trimDescription($artwork["DESCRIPTION"], 125); ?></td>
                    <td class="center"><a href="order.php?artwork=<?php echo $artwork['ARTWORK_ID']; ?>"><button>Order</button></a></td>
                </tr>
                <?php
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