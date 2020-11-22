<?php
require_once("php/config.php");

verifyLogin("You must login to view this page. You will be redirected after a successful login.", "admin-artwork-add.php");

require_once("apps/artwork-add.php");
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
        <h2>Admin Centre - Add Artwork</h2>
    </div>

    <?php if (areFormErrors()) { ?>
        <div class="alert alert-danger" role="alert">Please check the form for errors and try again.</div>
    <?php } ?>

    <div class="row">
        <div class="col-md-12 order-md-1">
            <form class="needs-validation" method="POST" action="admin-artwork-add.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="NAME">Artwork Name</label>
                    <input type="text" class="form-control" name="NAME" id="NAME" maxlength="255" required="required" value="<?php echo getValue("NAME"); ?>">
                    <div class="invalid-feedback"><?php getErrorStatus("NAME"); ?></div>
                </div>

                <div class="mb-3">
                    <label for="DATE_COMPLETION">Completion Date</label>
                    <input type="date" class="form-control" name="DATE_COMPLETION" id="DATE_COMPLETION" required="required" value="<?php echo getValue("DATE_COMPLETION"); ?>">
                    <div class="invalid-feedback"><?php getErrorStatus("DATE_COMPLETION"); ?></div>
                </div>

                <div class="mb-3">
                    <label for="WIDTH">Width (mm)</label>
                    <input type="number" class="form-control" name="WIDTH" id="WIDTH" min="0" step="1"  required="required" value="<?php echo getValue("WIDTH"); ?>">
                    <div class="invalid-feedback"><?php getErrorStatus("WIDTH"); ?></div>
                </div>

                <div class="mb-3">
                    <label for="HEIGHT">Height (mm)</label>
                    <input type="number" class="form-control" name="HEIGHT" id="HEIGHT" min="0" step="1"  required="required" value="<?php echo getValue("HEIGHT"); ?>">
                    <div class="invalid-feedback"><?php getErrorStatus("HEIGHT"); ?></div>
                </div>

                <div class="mb-3">
                    <label for="PRICE">Price (£)</label>
                    <input type="number" class="form-control" name="PRICE" id="PRICE" min="0" step="0.01"  required="required" value="<?php echo getValue("PRICE"); ?>">
                    <div class="invalid-feedback"><?php getErrorStatus("PRICE"); ?></div>
                </div>

                <div class="mb-3">
                    <label for="DESCRIPTION">Description</label><br>
                    <textarea class="form-control" name="DESCRIPTION" id="DESCRIPTION" rows="6" maxlength="1000000" required="required"><?php echo getValue("DESCRIPTION"); ?></textarea>
                    <div class="invalid-feedback"><?php getErrorStatus("DESCRIPTION"); ?></div>
                </div>

                <div class="mb-3">
                    <label for="IMAGE">Image</label>
                    <input type="file" class="form-control-file" name="IMAGE" id="IMAGE">
                    <div class="invalid-feedback"><?php getErrorStatus("IMAGE"); ?></div>
                </div>

                <div class="mb-3">
                    <label for="IMAGE_SOURCE">Image Source</label>
                    <input type="text" class="form-control" name="IMAGE_SOURCE" id="IMAGE_SOURCE" maxlength="1000" value="<?php echo getValue("IMAGE_SOURCE"); ?>">
                    <div class="invalid-feedback"><?php getErrorStatus("IMAGE_SOURCE"); ?></div>
                </div>

                <hr class="mb-4">

                <div class="row">
                    <a href="index.php" class="col-md-3"><button class="btn btn-secondary btn-block" type="button">Cancel</button></a>
                    <button class="btn btn-primary btn-block col-md-9" type="submit" name="submit">Create</button>
                </div>

                <hr class="mb-4">
            </form>
        </div>
    </div>


    <footer>
        <p><a href="index.php">Homepage</a></p>
    </footer>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>