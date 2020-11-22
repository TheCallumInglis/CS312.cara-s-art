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
    <link rel="stylesheet" href="css/style.css?v=<?php echo CSS_VERSION; ?>">
</head>

<body>
<?php include("header.php"); ?>
<div class="container">
    <div class="py-5 text-center">
        <h2>Admin Centre - Artwork Orders</h2>
    </div>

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
                        <a href="index.php" class="col-md-3"><button class="btn btn-secondary btn-block" type="button">Cancel</button></a>
                        <button class="btn btn-primary btn-block col-md-9" type="submit" name="submit">Login</button>
                    </div>

                    <hr class="mb-4">
                </form>
            </div>
        </div>

    <?php } else { ?>

    <table>
        <thead>
        <tr>
            <th colspan="6">Customer</th>
            <th colspan="7">Artwork</th>
        </tr>
        <tr>
            <th>Order No.</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Phone No.</th>
            <th>Email</th>
            <th>Address</th>
            <th>Artwork ID</th>
            <th>Name</th>
            <th>Date of Completion</th>
            <th>Width (mm)</th>
            <th>Height (mm)</th>
            <th>Price</th>
            <th>Description</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $artworkOrders = getArtworkOrders();

        if (count($artworkOrders) == 0) { ?>
            <tr><td colspan="13">No Orders Found</td></tr>

        <?php } else {
            foreach ($artworkOrders as $artworkOrder) {
                ?>
                <tr>
                    <td class="center"><?php echo $artworkOrder["ORDER_ID"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["F_NAME"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["S_NAME"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["PHONE_NUMBER"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["EMAIL"]; ?></td>
                    <td class="center"><?php echo formatAddress($artworkOrder); ?></td>
                    <td class="center"><?php echo $artworkOrder["ARTWORK_ID"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["NAME"]; ?></td>
                    <td class="center"><?php echo formatDate($artworkOrder["DATE_COMPLETION"]); ?></td>
                    <td class="center"><?php echo $artworkOrder["WIDTH"]; ?></td>
                    <td class="center"><?php echo $artworkOrder["HEIGHT"]; ?></td>
                    <td class="center"><?php echo formatCurrency($artworkOrder["PRICE"]); ?></td>
                    <td><?php echo trimDescription($artworkOrder["DESCRIPTION"], 125); ?></td>
                </tr>
                <?php
            }
        }
        ?>
        </tbody>
    </table>

    <hr>

    <div class="py-5 text-center">
        <h2>Test & Protect</h2>
    </div>
    <table>
        <thead class="center">
            <tr>
                <th>Record ID</th>
                <th>Created</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone No.</th>
                <th>Address</th>
                <th>Visit Date & Time</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $contacts = getTrackAndTrace();

        if (count($contacts) == 0) { ?>
            <tr><td colspan="6">No Contacts Found</td></tr>

        <?php } else {
            foreach ($contacts as $contact) {
                ?>
                <tr>
                    <td class="center"><?php echo $contact["PROTECT_ID"]; ?></td>
                    <td class="center"><?php echo $contact["CREATED"]; ?></td>
                    <td class="center"><?php echo $contact["F_NAME"]; ?></td>
                    <td class="center"><?php echo $contact["S_NAME"]; ?></td>
                    <td class="center"><?php echo $contact["PHONE_NUMBER"]; ?></td>
                    <td class="center"><?php echo formatAddress($contact); ?></td>
                    <td class="center"><?php echo formatDate($contact["VISIT_DATE"]) . " " . formatTime($contact["VISIT_TIME"]); ?></td>
                </tr>
                <?php
            }
        }
        ?>
        </tbody>
    </table>
    <?php } ?>

    <footer>
        <p><a href="index.php">Homepage</a></p>
    </footer>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>