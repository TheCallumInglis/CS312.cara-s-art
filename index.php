<?php
    require_once("php/config.php");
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
    <?php include("apps/index-carousel.php"); ?>

    <div class="container marketing">
        <div class="row featurette">
            <div class="col-md-7">
                <h2 class="featurette-heading">Cara's Artwork</h2>
                <p class="lead">A brief description of my artwork. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc eleifend egestas lacus, gravida rhoncus nibh ullamcorper sed. Fusce vitae sem tristique, tristique justo sed, facilisis tortor. Etiam nibh sem, convallis non ullamcorper non, condimentum in lorem.</p>
            </div>
            <div class="col-md-5">
                <img src="img/creative-commons-cara.jpg" class="img-fluid" alt="Creative Commons Cara">
                <span>"Cara" - Photo by <a href="https://unsplash.com/@_marcotesti?utm_source=unsplash&amp;utm_medium=referral&amp;utm_content=creditCopyText">Marco Testi</a> on <a href="https://unsplash.com/images/stock/creative-common?utm_source=unsplash&amp;utm_medium=referral&amp;utm_content=creditCopyText">Unsplash</a></span>
            </div>
        </div>

        <hr class="featurette-divider">

<!--        @TODO Format/Style-->
        <div class="row">
            <div class="col-md-6 order-md-1 center">
                <h4 class="mb-3">Current Listings</h4>
                <p>Here you can view all of my current artwork</p>
                <p><a href="listing.php" class="btn btn-info">View Listings</a></p>
            </div>

            <div class="col-md-6 order-md-1 center">
                <h4 class="mb-3">Track & Trace</h4>
                <p>Before visiting the gallery, you must first complete the <a href="track-and-trace.php">Track & Trace</a> form.</p>
                <p><a href="track-and-trace.php" class="btn btn-outline-info">Complete Form</a></p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 order-md-1 center">
                <h4 class="mb-3">Admin Area</h4>
                <p><a href="admin.php" class="btn btn-outline-info">Login</a></p>
            </div>
        </div>
    </div>
</main>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
<script>
    // Set Carousel Speed
    $('.carousel').carousel({
        interval: 3000
    })
</script>
</body>
</html>