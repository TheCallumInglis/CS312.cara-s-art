<?php
    require_once("php/config.php");
?>

<!doctype html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo CSS_VERSION; ?>">
</head>

<body>
<div>
    <h1>Art Listings</h1>
    <p>View & Order our current listings</p>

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
                    <td class="center"><?php echo formatCurrent($artwork["PRICE"]); ?></td>
                    <td><?php echo trimDescription($artwork["DESCRIPTION"], 125); ?></td>
                    <td class="center"><a href="order.php?artwork=<?php echo $artwork['ARTWORK_ID']; ?>"><button>Order</button></a></td>
                </tr>
                <?php
            }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>