<?php
require_once("php/config.php");
require_once("apps/track-and-trace-create.php");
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
    <section class="jumbotron text-center page-header track-and-trace">
        <div class="container">
            <h1>Track &amp; Trace</h1>
            <p class="lead font-italic">"We're always watching"</p>
        </div>
    </section>

    <div class="container">
        <?php if (isset($alert)) { ?>
            <div class="alert <?php echo $alert["STYLE"]; ?> center" role="alert"><?php echo $alert["MESSAGE"]; ?></div>
        <?php } ?>

        <?php if (areFormErrors()) { ?>
            <div class="alert alert-danger" role="alert">Please check the form for errors and try again.</div>
        <?php } ?>

        <div class="row">
            <div class="col-md-12 order-md-1">
                <form class="needs-validation" method="POST" action="track-and-trace.php">

                    <h4 class="mb-3">Contact Details</h4>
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
                        <label for="ADDRESS_1">Address</label>
                        <input type="text" class="form-control" id="ADDRESS_1" name="ADDRESS_1" placeholder="16 Richmond Street" required="required" maxlength="100" value="<?php echo getValue("ADDRESS_1"); ?>">
                        <div class="invalid-feedback"><?php getErrorStatus("ADDRESS_1"); ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="ADDRESS_2">Address 2 <span class="text-muted">(Optional)</span></label>
                        <input type="text" class="form-control" id="ADDRESS_2" name="ADDRESS_2" maxlength="100" value="<?php echo getValue("ADDRESS_2"); ?>">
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
                            <label for="ADDRESS_POSTCODE">Postcode</label>
                            <input type="text" class="form-control" id="ADDRESS_POSTCODE" name="ADDRESS_POSTCODE" placeholder="G1 1XQ" required="required" maxlength="10" value="<?php echo getValue("ADDRESS_POSTCODE"); ?>">
                            <div class="invalid-feedback"><?php getErrorStatus("ADDRESS_POSTCODE"); ?></div>
                        </div>
                    </div>
                    <hr>

                    <h4 class="mb-3">Visit Details</h4>
                    <div class="row">
                        <div class="col-md-3 mb-3 col-md-6 col-lg-3">
                            <label for="VISIT_DATE">Date of Visit</label>
                            <input type="date" class="form-control" id="VISIT_DATE" name="VISIT_DATE" min="<?php echo date("Y-m-d"); ?>" required="required" value="<?php echo getValue("VISIT_DATE"); ?>">
                            <div class="invalid-feedback"><?php getErrorStatus("VISIT_DATE"); ?></div>
                        </div>
                        <div class="col-md-2 mb-6 col-md-6 col-lg-3">
                            <label for="VISIT_TIME">Time of Visit</label>
                            <input type="time" class="form-control" id="VISIT_TIME" name="VISIT_TIME" required="required" value="<?php echo getValue("VISIT_TIME"); ?>" min="10:00" max="16:30">
                            <div class="invalid-feedback"><?php getErrorStatus("VISIT_TIME"); ?></div>
                        </div>
                        <div class="col-md-12">
                            <div class="info">We are open from 10:00 to 17:00, 7-days/week. Last admission is 30 mins before closing.</div>
                        </div>
                    </div>

                    <hr class="mb-4">

                    <div class="row">
                        <div class="col-md-3 col-sm-12 mt-2">
                            <a href="index.php" class="btn btn-outline-secondary btn-block">Cancel</a>
                        </div>
                        <div class="col-md-9 col-sm-12 mt-2">
                            <button class="btn btn-primary btn-block" type="submit" name="submit">Submit</button>
                        </div>
                    </div>

                    <hr class="mb-4">
                </form>
            </div>
        </div>
    </div>
</main>
<?php include("footer.php"); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>