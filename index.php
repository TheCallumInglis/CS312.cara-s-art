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
        <h1>Cara's Artwork</h1>
        <p>A brief description of my artwork. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc eleifend egestas lacus, gravida rhoncus nibh ullamcorper sed. Fusce vitae sem tristique, tristique justo sed, facilisis tortor. Etiam nibh sem, convallis non ullamcorper non, condimentum in lorem.</p>
        <a href="listing.php"><button>View Listings</button></a>
    </div>

    <div>
        <h2>Track & Trace</h2>
        <p>Before visiting the gallery, you must first complete the <a href="track-and-trace.php">Track & Trace</a> form.</p>
        <a href="track-and-trace.php"><button>View Form</button></a>
    </div>

    <footer>
        <p><a href="admin.php">Admin Area</a></p>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>