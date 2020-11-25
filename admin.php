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
                            <a href="index.php" class="col-md-3"><button class="btn btn-secondary btn-block" type="button">Cancel</button></a>
                            <button class="btn btn-primary btn-block col-md-9" type="submit" name="submit">Login</button>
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
                    <th>Customer</th>
                    <th>Artwork</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if (count(getArtworkOrders(true)) == 0) { ?>
                <tr><td colspan="5">No Orders Found</td></tr>

            <?php } else { ?>
                <tr><td colspan="5">Loading Orders</td></tr>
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

<script>
    // Source: https://datatables.net/examples/api/row_details.html
    function formatArtworkOrders ( d ) {
        return '' +
            '<div class="row pb-3">\n' +
            '    <div class="col-md-7">\n' +
            '        <h3>Artwork Detail</h3>\n' +
            '        <p class="mb-0"><b>Artwork Name:</b> '+d.NAME+'</p>\n' +
            '        <p class="mb-0"><b>Description:</b> '+d.DESCRIPTION+'</p>\n' +
            '    </div>\n' +
            '    <div class="col-md-5 border-left">\n' +
            '        <h3>&nbsp;</h3>\n' +
            '        <p class="mb-0"><b>Artwork ID: </b>'+d.ARTWORK_ID+'</p>\n' +
            '        <p class="mb-0"><b>Completed: </b>'+d.DATE_COMPLETION+'</p>\n' + // @TODO FORMAT
            '        <p class="mb-0"><b>Dimensions: </b>'+d.WIDTH+'mm x '+d.HEIGHT+'mm</p>\n' +
            '        <p class="mb-0"><b>Price: </b>£'+d.PRICE+'</p>\n' + // @TODO FORMAT
            '    </div>\n' +
            '</div>'+

            '<div class="row mt-3">\n' +
            '    <div class="col-md-7">\n' +
            '        <h3>Customer Detail</h3>\n' +
            '        <p>'+d.ADDRESS+'</p>\n' +
            '    </div>\n' +
            '    <div class="col-md-5 border-left">\n' +
            '        <h3>&nbsp;</h3>\n' +
            '        <p class="mb-0"><b>Customer Name:</b> '+d.CUSTOMER_NAME+'</p>\n' +
            '        <p class="mb-0"><b>Phone No.: </b><a href="tel:+44'+d.PHONE_NUMBER+'">+44'+d.PHONE_NUMBER+'</a></p>\n' +
            '        <p class="mb-0"><b>Email: </b><a href="mailto:'+d.EMAIL+'">'+d.EMAIL+'</a></p>\n' +
            '    </div>\n' +
            '</div>'+

            '<div class="row mt-3">\n' +
            '    <div class="col-md-7">\n' +
            '        <h3>Image Preview</h3>\n' +
            '    </div>\n' +
            '    <div class="col-md-5 border-left">\n' +
            '        <img class="img-fluid m-auto" src="apps/get-image.php?artwork='+d.ARTWORK_ID+'" alt="'+d.NAME+'">'+
            '    </div>\n' +
            '</div>';
    }

    function formatTestandprotect ( d ) {
        return '' +
            '<div class="row pb-3">\n' +
            '    <div class="col-md-7">\n' +
            '        <h3>Test &amp; Protect Detail</h3>\n' +
            '        <p class="mb-0"><b>Booking Created:</b> '+d.CREATED+'</p>\n' +
            '        <p class="mb-0"><b>Visit Date:</b> '+d.VISIT_DATE+'</p>\n' +
            '        <p class="mb-0"><b>Visit Time:</b> '+d.VISIT_TIME+'</p>\n' +
            '    </div>\n' +
            '</div>'+

            '<div class="row mt-3">\n' +
            '    <div class="col-md-7">\n' +
            '        <h3>Customer Detail</h3>\n' +
            '        <p>'+d.ADDRESS+'</p>\n' +
            '    </div>\n' +
            '    <div class="col-md-5 border-left">\n' +
            '        <h3>&nbsp;</h3>\n' +
            '        <p class="mb-0"><b>Customer Name:</b> '+d.CUSTOMER_NAME+'</p>\n' +
            '        <p class="mb-0"><b>Phone No.: </b><a href="tel:+44'+d.PHONE_NUMBER+'">+44'+d.PHONE_NUMBER+'</a></p>\n' +
            '    </div>\n' +
            '</div>';
    }

    $(document).ready(function() {
        // @TODO FORMAT Dates, Times, Currencies

        /* Orders Table */
        var ordersTable = $('#orders-table').DataTable( {
            responsive: {
                details: false
            },
            ajax: "apps/get-orders.php",
            columns: [
                {
                    "className": 'details-control',
                    "orderable": false,
                    "data": null,
                    "defaultContent": ''
                },
                { "className": "center expand", "data": "ORDER_ID", "render": function (data) {return `#${data}`;}},
                {
                    "className": "center",
                    "data": "CUSTOMER_NAME",
                    "width" : "20%"
                },
                {
                    "className": "center text-break",
                    "data": "NAME",
                    "render": function (data, type, row) {
                        return `<a href="listing-view.php?artwork=${row.ARTWORK_ID}" target=_blank>${row.NAME}</a>`;
                    },
                    "width" : "20%",
                },
                { "className": "text-right", "data": "PRICE", render: $.fn.dataTable.render.number( ',', '.', 2, '£' )},
            ],
            order: [[1, 'asc']]
        });

        // Add event listener for opening and closing details
        $('#orders-table tbody').on('click', 'td.details-control,td.expand', function () {
            var tr = $(this).closest('tr');
            var row = ordersTable.row( tr );

            if ( row.child.isShown() ) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }
            else {
                // Open this row
                row.child( formatArtworkOrders(row.data()) ).show();
                tr.addClass('shown');
            }
        });



        /* Test & Protect Table */
        var testandprotectTable = $('#testandprotect-table').DataTable( {
            responsive: {
                details: false
            },
            ajax: "apps/get-testandprotect.php",
            columns: [
                {
                    "className": 'details-control',
                    "orderable": false,
                    "data": null,
                    "defaultContent": ''
                },
                { "className": "center expand", "data": "PROTECT_ID"},
                {
                    "className": "center text-break",
                    "data": "CUSTOMER_NAME",
                    "width" : "50%"
                },
                {
                    "className": "center",
                    "data": "VISIT_DATE",
                    "render": function (data, type) {
                        var dateSplit = data.split('-');
                        return type === "display" || type === "filter" ?
                            dateSplit[2] +'/'+ dateSplit[1] +'/'+ dateSplit[0] :
                            data;
                    }
                },
                {
                    "className": "center",
                    "data": "VISIT_TIME",
                    "render": function (data, type) {
                        var dateSplit = data.split(':');
                        return type === "display" || type === "filter" ?
                            dateSplit[0] +':'+ dateSplit[1] :
                            data;
                    }
                }
            ],
            order: [[3, 'desc'],[4, 'desc']]
        });

        // Add event listener for opening and closing details
        $('#testandprotect-table tbody').on('click', 'td.details-control,td.expand', function () {
            var tr = $(this).closest('tr');
            var row = testandprotectTable.row( tr );

            if ( row.child.isShown() ) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }
            else {
                // Open this row
                row.child( formatTestandprotect(row.data()) ).show();
                tr.addClass('shown');
            }
        });
    });
</script>

</body>
</html>