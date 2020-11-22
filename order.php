<?php
require_once("php/config.php");
require_once("apps/order-create.php");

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css?v=<?php echo CSS_VERSION; ?>">
</head>

<body>
<?php include("header.php"); ?>
<div class="container">
    <div class="py-5 text-center">
        <h2>Order Artwork</h2>
    </div>

    <?php if (areFormErrors()) { ?>
        <div class="alert alert-danger" role="alert">Please check the form for errors and try again.</div>
    <?php } ?>

    <div class="row">
        <div class="col-md-12 order-md-1">
            <h4 class="mb-3">Order Summary</h4>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Artwork Name</label>
                    <input type="text" class="form-control" value="<?php echo $artwork["NAME"]; ?>" disabled>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Artwork Price</label>
                    <input type="text" class="form-control" value="<?php echo formatCurrency($artwork["PRICE"]); ?>" disabled>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Artwork ID</label>
                    <input type="text" class="form-control" value="<?php echo $artwork["ARTWORK_ID"]; ?>" disabled>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <label>Artwork Description</label>
                    <textarea class="form-control" rows="6" disabled><?php echo $artwork["DESCRIPTION"]; ?></textarea>
                </div>
            </div>
            <hr class="mb-4">

            <h4 class="mb-3">Billing Address</h4>
            <form class="needs-validation" method="POST" action="order.php?artwork=<?php echo $artwork["ARTWORK_ID"]; ?>">
                <input type="text" class="hidden" name="ARTWORK_ID" value="<?php echo $artwork["ARTWORK_ID"]; ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="F_NAME">First name</label>
                        <input type="text" class="form-control" id="F_NAME" name="F_NAME" placeholder="John" required="required" maxlength="60" value="<?php echo getValue("F_NAME"); ?>">
                        <div class="invalid-feedback"><?php getErrorStatus("F_NAME"); ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="S_NAME">Last name</label>
                        <input type="text" class="form-control" id="S_NAME" name="S_NAME" placeholder="Smith" required="required" maxlength="60" value="<?php echo getValue("S_NAME"); ?>">
                        <div class="invalid-feedback"><?php getErrorStatus("S_NAME"); ?></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="PHONE_NUMBER">Phone Number</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">+44</span>
                        </div>
                        <input type="text" class="form-control" id="PHONE_NUMBER" name="PHONE_NUMBER" placeholder="Phone Number" required="required" maxlength="15" value="<?php echo getValue("PHONE_NUMBER"); ?>">
                        <div class="invalid-feedback"><?php getErrorStatus("PHONE_NUMBER"); ?></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="EMAIL">Email</label>
                    <input type="email" class="form-control" id="EMAIL" name="EMAIL" placeholder="hello@caras-artwork.local" required="required" maxlength="255" value="<?php echo getValue("EMAIL"); ?>">
                    <div class="invalid-feedback"><?php getErrorStatus("EMAIL"); ?></div>
                </div>

                <div class="mb-3">
                    <label for="ADDRESS_1">Address</label>
                    <input type="text" class="form-control" id="ADDRESS_1" name="ADDRESS_1" placeholder="16 Richmond Street" required="required" maxlength="100" value="<?php echo getValue("ADDRESS_1"); ?>">
                    <div class="invalid-feedback"><?php getErrorStatus("ADDRESS_1"); ?></div>
                </div>

                <div class="mb-3">
                    <label for="ADDRESS_2">Address 2 <span class="text-muted">(Optional)</span></label>
                    <input type="text" class="form-control" id="ADDRESS_2" name="ADDRESS_2" maxlength="100" value="<?php echo getValue("ADDRESS_2"); ?>">
                    <div class="invalid-feedback"><?php getErrorStatus("ADDRESS_2"); ?></div>
                </div>

                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label for="ADDRESS_CITY">City</label>
                        <input type="text" class="form-control" id="ADDRESS_CITY" name="ADDRESS_CITY" placeholder="Glasgow" required="required" maxlength="100" value="<?php echo getValue("ADDRESS_CITY"); ?>">
                        <div class="invalid-feedback"><?php getErrorStatus("ADDRESS_CITY"); ?></div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="ADDRESS_COUNTRY">Country</label>
                        <input type="text" class="form-control" id="ADDRESS_COUNTRY" name="ADDRESS_COUNTRY" placeholder="United Kingdom" required="required" maxlength="100" value="<?php echo getValue("ADDRESS_COUNTRY"); ?>">
                        <div class="invalid-feedback"><?php getErrorStatus("ADDRESS_COUNTRY"); ?></div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="zip">Postcode</label>
                        <input type="text" class="form-control" id="ADDRESS_POSTCODE" name="ADDRESS_POSTCODE" placeholder="G1 1XQ" required="required" maxlength="10" value="<?php echo getValue("ADDRESS_POSTCODE"); ?>">
                        <div class="invalid-feedback"><?php getErrorStatus("ADDRESS_POSTCODE"); ?></div>
                    </div>
                </div>

                <hr class="mb-4">

                <div class="row">
                    <a href="index.php" class="col-md-3"><button class="btn btn-outline-secondary btn-block" type="button">Cancel</button></a>
                    <a class="col-md-3"><button class="btn btn-secondary btn-block" type="button" onclick="history.back()">Back</button></a>
                    <button class="btn btn-primary btn-block col-md-6" type="submit" name="submit">Place Order</button>
                </div>

                <hr class="mb-4">
            </form>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>