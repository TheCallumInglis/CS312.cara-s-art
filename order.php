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

<body>
<div class="container">
    <div class="py-5 text-center">
        <h2>Order Artwork</h2>
    </div>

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
            <form class="needs-validation" method="POST" action="apps/create-order.php">
                <input type="text" class="hidden" name="ARTWORK_ID" value="<?php echo $artwork["ARTWORK_ID"]; ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="F_NAME">First name</label>
                        <input type="text" class="form-control" id="F_NAME" name="F_NAME" placeholder="John" required="required" maxlength="60">
                        <div class="invalid-feedback">
                            Valid first name is required.
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="S_NAME">Last name</label>
                        <input type="text" class="form-control" id="S_NAME" name="S_NAME" placeholder="Smith" required="required" maxlength="60">
                        <div class="invalid-feedback">
                            Valid last name is required.
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="PHONE_NUMBER">Phone Number</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">+44</span>
                        </div>
                        <input type="text" class="form-control" id="PHONE_NUMBER" name="PHONE_NUMBER" placeholder="Phone Number" required="required" maxlength="15">
                        <div class="invalid-feedback">
                            Your phone number is required
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="EMAIL">Email</label>
                    <input type="email" class="form-control" id="EMAIL" name="EMAIL" placeholder="hello@caras-artwork.local" required="required" maxlength="255">
                    <div class="invalid-feedback">
                        Your email address is required
                    </div>
                </div>

                <div class="mb-3">
                    <label for="ADDRESS_1">Address</label>
                    <input type="text" class="form-control" id="ADDRESS_1" name="ADDRESS_1" placeholder="16 Richmond Street" required="required" maxlength="100">
                    <div class="invalid-feedback">
                        Please enter your shipping address.
                    </div>
                </div>

                <div class="mb-3">
                    <label for="ADDRESS_2">Address 2 <span class="text-muted">(Optional)</span></label>
                    <input type="text" class="form-control" id="ADDRESS_2" name="ADDRESS_2" maxlength="100">
                </div>

                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label for="ADDRESS_CITY">City</label>
                        <input type="text" class="form-control" id="ADDRESS_CITY" name="ADDRESS_CITY" placeholder="Glasgow" required="required" maxlength="100">
                        <div class="invalid-feedback">
                            Please provide a valid city.
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="ADDRESS_COUNTRY">Country</label>
                        <input type="text" class="form-control" id="ADDRESS_COUNTRY" name="ADDRESS_COUNTRY" placeholder="United Kingdom" required="required" maxlength="100">
                        <div class="invalid-feedback">
                            Please provide a valid country.
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="zip">Postcode</label>
                        <input type="text" class="form-control" id="ADDRESS_POSTCODE" name="ADDRESS_POSTCODE" placeholder="G1 1XQ" required="required" maxlength="10">
                        <div class="invalid-feedback">
                            Postcode required.
                        </div>
                    </div>
                </div>

                <hr class="mb-4">

                <div class="row">
                    <a href="index.php" class="col-md-3"><button class="btn btn-secondary btn-block" type="button">Cancel</button></a>
                    <button class="btn btn-primary btn-block col-md-9" type="submit">Place Order</button>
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