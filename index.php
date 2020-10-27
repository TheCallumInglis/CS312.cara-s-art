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
<?php include("header.php"); ?>
<div class="container">
    <div class="py-5 text-center">
        <h1>Cara's Artwork</h1>
        <p>A brief description of my artwork. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc eleifend egestas lacus, gravida rhoncus nibh ullamcorper sed. Fusce vitae sem tristique, tristique justo sed, facilisis tortor. Etiam nibh sem, convallis non ullamcorper non, condimentum in lorem.</p>
    </div>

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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>