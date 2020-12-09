<?php
require_once("php/config.php");

if (isset($_GET['logout'])) { logout(); }

$loginStatus = (isset($_POST["PASSWORD"])) ? login($_POST["PASSWORD"]) : loginStatus();

?>

<!doctype html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo CSS_VERSION; ?>">
</head>

<body>
<?php include("header.php"); ?>
<main role="main">
    <section class="jumbotron text-center page-header view-admin">
        <div class="container">
            <h1>Admin Centre</h1>
            <p class="lead">Manage Orders, View Bookings &amp; Add Artwork</p>
        </div>
    </section>

    <div class="container">
        <?php if (!isloggedIn()) { ?>
            <div class="alert <?php echo $loginStatus["ALERT"]; ?>" role="alert"><?php echo $loginStatus["MESSAGE"]; ?></div>

            <div class="row">
                <div class="col-md-12 order-md-1">
                    <form class="needs-validation" method="POST" action="admin.php">
                        <div class="mb-3">
                            <label for="PASSWORD">Password</label>
                            <input type="password" class="form-control" id="PASSWORD" name="PASSWORD" maxlength="100" required="required">
                        </div>

                        <hr class="mb-4">

                        <div class="row">


                        </div>

                        <div class="row">
                            <div class="col-md-3 col-sm-12 mt-2">
                                <a class="btn btn-secondary btn-block" href="index.php">Cancel</a>
                            </div>
                            <div class="col-md-9 col-sm-12 mt-2">
                                <button class="btn btn-primary btn-block col-md-9" type="submit" name="submit">Login</button>
                            </div>
                        </div>

                        <hr class="mb-4">
                    </form>
                </div>
            </div>

        <?php } else { ?>

        <div class="py-5 text-center">
            <h2>All Orders</h2>
        </div>

        <table class="table" id="orders-table" style="width: 100%">
            <thead>
                <tr>
                    <th></th>
                    <th>Order No.</th>
                    <th>Order Date</th>
                    <th>Customer</th>
                    <th>Artwork</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if (count(getArtworkOrders(true)) == 0) { ?>
                <tr><td colspan="6">No Orders Found</td></tr>

            <?php } else { ?>
                <tr><td colspan="6">Loading Orders</td></tr>
            <?php } ?>
            </tbody>
        </table>

        <hr>

        <div class="py-5 text-center">
            <h2>Test & Protect</h2>
            <p>Visit History</p>
        </div>

        <table class="table" id="testandprotect-table" style="width: 100%">
            <thead>
            <tr>
                <th></th>
                <th>ID</th>
                <th>Customer</th>
                <th>Visit Date</th>
                <th>Visit Time</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (count(getTrackAndTrace(true)) == 0) { ?>
                <tr><td colspan="5">No Contacts Found</td></tr>

            <?php } else { ?>
                <tr><td colspan="5">Loading Track & Trace Info</td></tr>
            <?php } ?>
            </tbody>
        </table>
        <?php } ?>
    </div>
</main>
<?php include("footer.php"); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

<!--Admin Tables-->
<script src="js/script.js"></script>
<script>$(document).ready(function() { initialiseAdminTables(); });</script>

</body>
</html>