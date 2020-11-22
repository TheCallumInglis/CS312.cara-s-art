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
<div class="container">
    <div class="py-5 text-center">
        <h2>Art Listings</h2>
        <p>View & Order our current listings</p>
    </div>

    <div class="row">
        <div class="col-md-12 order-md-1">
            <?php if (isset($_GET['error'])) { ?>
                <div class="alert alert-danger" role="alert">
                    Error: Could Not Find Listing (err-<?php echo $_GET['error'];?>)
                </div>
            <?php } ?>

            <table class="table" id="listings">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Width (mm)</th>
                        <th>Height (mm)</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    foreach (getArtwork() as $artwork) {
                        ?>
                        <tr>
                            <td class="center">
                                <?php if (artworkHasImage($artwork)) { ?>
                                    <img class="img-fluid" src="apps/get-image.php?artwork=<?php echo $artwork['ARTWORK_ID']; ?>" alt="<?php echo $artwork["NAME"]; ?>">
                                <?php } else { ?>
                                    <img class="img-fluid" src="https://via.placeholder.com/150x150.png?text=Image+Not+Found" alt="Image could not be found">
                                <?php } ?>
                            </td>
                            <td class="center"><?php echo $artwork["NAME"]; ?></td>
                            <td class="center"><?php echo formatCurrency($artwork["PRICE"]); ?></td>
                            <td class="center"><?php echo $artwork["WIDTH"]; ?></td>
                            <td class="center"><?php echo $artwork["HEIGHT"]; ?></td>
                            <td class="center"><a href="listing-view.php?artwork=<?php echo $artwork['ARTWORK_ID']; ?>"><button class="btn btn-outline-info">More</button></a></td>
                        </tr>
                        <?php
                    }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p><a href="index.php">Home Page</a></p>
    </footer>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
        $('#listings').DataTable({
            "pageLength": 12,
            "lengthMenu": [[10, 12, 25, 50, -1], [10, 12, 25, 50, "All"]],
            "bFilter": false
        });
    });
</script>
</body>
</html>