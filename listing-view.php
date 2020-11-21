<?php
require_once("php/config.php");

// Artwork tag missing
if (!isset($_GET['artwork']) || strlen($_GET['artwork']) == 0) {
    header("Location: listing.php?error=missing-key");
}

$artwork = getArtworkByID($_GET['artwork']);

// Could not find artwork
if ($artwork == null) {
    header("Location: listing.php?error=invalid-artwork-id");
}
?>

<!doctype html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo SITE_TITLE; ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css?v=<?php echo CSS_VERSION; ?>">
</head>
<?php include("header.php"); ?>
<body>
<div class="container">
    <div class="py-5 text-center">
        <h2>Art Listings</h2>
        <p>Order</p>
    </div>

    <!-- Artwork Image -->
    <div class="row mb-3">
        <div class="col-12 themed-grid-col center">
            <figure class="figure">
            <?php if (artworkHasImage($artwork)) { ?>
                <img class="img-fluid img-60v mb-3" src="apps/get-image.php?artwork=<?php echo $artwork['ARTWORK_ID']; ?>" alt="<?php echo $artwork["NAME"]; ?>">
            <?php } else { ?>
                <img class="img-fluid img-60v mb-3" src="https://via.placeholder.com/1920x1080.png?text=Image+Not+Found" alt="Image could not be found">
            <?php } ?>
            <?php if (artworkHasSource($artwork)) { ?>
                <figcaption class="figure-caption">Image Source: <?php echo getArtworkSource($artwork); ?></figcaption>
            <?php } ?>
            </figure>
        </div>
    </div>

    <hr class="mb-4">

    <div class="row">
        <div class="col-md-12 order-md-1">
            <div class="row">
                <div class="col-2"></div>
                <div class="col-10"><h3><?php echo $artwork["NAME"]; ?></h3></div>
            </div>
            <div class="row">
                <div class="col-2 font-weight-bold">Artwork ID:</div>
                <div class="col-10"><?php echo $artwork["ARTWORK_ID"]; ?></div>
            </div>
            <div class="row">
                <div class="col-2 font-weight-bold">Completed:</div>
                <div class="col-10"><?php echo formatDate($artwork["DATE_COMPLETION"]); ?></div>
            </div>
            <div class="row">
                <div class="col-2 font-weight-bold">Dimensions:</div>
                <div class="col-10"><?php echo $artwork["WIDTH"] . "mm x " . $artwork["HEIGHT"] . "mm"; ?></div>
            </div>
            <div class="row">
                <div class="col-2 font-weight-bold">Price:</div>
                <div class="col-10"><?php echo formatCurrency($artwork["PRICE"]); ?></div>
            </div>
            <div class="row">
                <div class="col-2 font-weight-bold">Description:</div>
                <div class="col-10"><?php echo $artwork["DESCRIPTION"]; ?></div>
            </div>

            <div class="row pt-5">
                <div class="col-2"></div>
                <a class="col-md-3" href="listing.php"><button class="btn btn-secondary btn-block">Back</button></a>
                <a class="col-md-7" href="order.php?artwork=<?php echo $artwork['ARTWORK_ID']; ?>"><button class="btn btn-info btn-block">Place Order</button></a>
            </div>
        </div>
    </div>

    <hr class="mb-4">

    <footer>
        <p><a href="listing.php">Listings</a> | <a href="index.php">Home Page</a></p>
    </footer>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>