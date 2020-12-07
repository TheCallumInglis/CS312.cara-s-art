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

$numOrders = getNumberOrdersForArtwork($artwork, "-7 days");
?>

<!doctype html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css?v=<?php echo CSS_VERSION; ?>">
</head>
<body>
<?php include("header.php"); ?>
<main role="main">
    <section class="jumbotron text-center page-header view-gallery">
        <div class="container">
            <h1>Order Artwork</h1>
            <p class="lead">Looks like you've found something you like!</p>
        </div>
    </section>

    <div class="container">

        <!-- Artwork Image -->
        <div class="row mb-3 mt-3">
            <div class="col-12 themed-grid-col center">
                <figure class="figure frame popular-ribbon-box">
                    <?php getArtworkImage($artwork); ?>
                    <?php if (isArtworkPopular($artwork)) { ?>
                    <div class="popular-ribbon"><span>Popular</span></div>
                    <?php } ?>
                </figure>
                <?php if (artworkHasSource($artwork)) { ?>
                <div class="figure-caption">Image Source: <?php echo getArtworkSource($artwork); ?></div>
                <?php } ?>
            </div>
        </div>

        <hr>

        <div class="row">
            <div class="col-md-7">
                <h3><?php echo $artwork["NAME"]; ?></h3>
                <p><?php echo $artwork["DESCRIPTION"]; ?></p>
            </div>
            <div class="col-md-5 border-left">
                <p class="mb-0"><b>Artwork ID: </b><?php echo $artwork["ARTWORK_ID"]; ?></p>
                <p class="mb-0"><b>Completed: </b><?php echo formatDate($artwork["DATE_COMPLETION"]); ?></p>
                <p class="mb-0"><b>Dimensions: </b><?php echo $artwork["WIDTH"] . "mm x " . $artwork["HEIGHT"] . "mm"; ?></p>
                <p class="mb-0"><b>Price: </b><?php echo formatCurrency($artwork["PRICE"]); ?></p>
                <hr>
                <p class="mb-0"><?php echo ($numOrders > 0) ? "🔥" : "ℹ" ?> This artwork has been ordered <?php echo $numOrders; ?> times in the last 7 days</p>
            </div>
        </div>

        <hr class="mb-4">

        <div class="row">
            <div class="col-md-3 col-sm-12 mt-2">
                <a class="btn btn-secondary btn-block" href="listing.php">Back</a>
            </div>
            <div class="col-md-9 col-sm-12 mt-2">
                <a class="btn btn-info btn-block" href="order.php?artwork=<?php echo $artwork['ARTWORK_ID']; ?>">Place Order</a>
            </div>
        </div>

        <hr class="mb-4">
    </div>
</main>
<?php include("footer.php"); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>