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
                <div class="card">
                    <img src="img/creative-commons-cara.jpg" class="img-fluid card-img-top" alt="Creative Commons Cara">
                    <div class="card-footer">
                        <small class="text-muted">"Cara" - Photo by <a href="https://unsplash.com/@_marcotesti?utm_source=unsplash&amp;utm_medium=referral&amp;utm_content=creditCopyText">Marco Testi</a> on <a href="https://unsplash.com/images/stock/creative-common?utm_source=unsplash&amp;utm_medium=referral&amp;utm_content=creditCopyText">Unsplash</a></small>
                    </div>
                </div>
            </div>
        </div>

        <hr class="featurette-divider">

        <div class="card-deck">
            <div class="card">
                <img src="img/creative-commons-gallery.jpg" class="img-fluid card-img-top" alt="Creative Commons Gallery">
                <div class="card-body">
                    <h5 class="card-title">The Collection</h5>
                    <p class="card-text">View my collection and order what you like! All artwork is in stock and ready for immediate dispatch.</p>
                    <p><a class="btn btn-info" href="listing.php">View Listings</a></p>
                </div>
                <div class="card-footer">
                    <small class="text-muted">Photo by <a href="https://unsplash.com/@deuxdoom?utm_source=unsplash&amp;utm_medium=referral&amp;utm_content=creditCopyText">Eric Park</a> on <a href="https://unsplash.com/s/photos/gallery?utm_source=unsplash&amp;utm_medium=referral&amp;utm_content=creditCopyText">Unsplash</a></small>
                </div>
            </div>

            <div class="card">
                <img src="img/creative-commons-covid.jpg" class="img-fluid card-img-top" alt="Creative Commons Covid-19 Graphic">
                <div class="card-body">
                    <h5 class="card-title">Track & Trace</h5>
                    <p class="card-text">All in-person visits are by appointment only. Before visiting the gallery, you must first complete the <a href="track-and-trace.php">Track & Trace</a> form.</p>
                    <p><a href="track-and-trace.php" class="btn btn-outline-info">Book Now</a></p>
                </div>
                <div class="card-footer">
                    <small class="text-muted">Photo by <a href="https://unsplash.com/@cdc?utm_source=unsplash&amp;utm_medium=referral&amp;utm_content=creditCopyText">CDC</a> on <a href="https://unsplash.com/s/photos/virus?utm_source=unsplash&amp;utm_medium=referral&amp;utm_content=creditCopyText">Unsplash</a></small>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="footer py-3 mt-20">
    <div class="container">
        <span class="text-muted">&copy; <a href="https://calluminglis.com">Callum Inglis</a> - 3rd Year, MEng Computer Science, University of Strathclyde.</span>
    </div>
</footer>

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