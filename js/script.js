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

function formatTestAndProtect (d ) {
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

function initialiseAdminTables() {

    /* Orders Table */
    var ordersTable = $('#orders-table').DataTable({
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
            {
                "className": "center expand", "data": "ORDER_ID", "render": function (data) {
                    return `#${data}`;
                }
            },
            {
                "className": "center expand", "data": "ORDER_DATE", "render": function (data) {
                    return new Date(data).toLocaleString();
                }
            },
            {
                "className": "center",
                "data": "CUSTOMER_NAME",
                "width": "20%"
            },
            {
                "className": "center text-break",
                "data": "NAME",
                "render": function (data, type, row) {
                    return `<a href="listing-view.php?artwork=${row.ARTWORK_ID}" target=_blank>${row.NAME}</a>`;
                },
                "width": "20%",
            },
            {"className": "text-right", "data": "PRICE", render: $.fn.dataTable.render.number(',', '.', 2, '£')},
        ],
        order: [[1, 'desc']]
    });

    // Add event listener for opening and closing details
    $('#orders-table tbody').on('click', 'td.details-control,td.expand', function () {
        var tr = $(this).closest('tr');
        var row = ordersTable.row(tr);

        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            // Open this row
            row.child(formatArtworkOrders(row.data())).show();
            tr.addClass('shown');
        }
    });



    /* Test & Protect Table */
    var testAndProtectTable = $('#testandprotect-table').DataTable({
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
            {"className": "center expand", "data": "PROTECT_ID"},
            {
                "className": "center text-break",
                "data": "CUSTOMER_NAME",
                "width": "50%"
            },
            {
                "className": "center",
                "data": "VISIT_DATE",
                "render": function (data, type) {
                    var dateSplit = data.split('-');
                    return type === "display" || type === "filter" ?
                        dateSplit[2] + '/' + dateSplit[1] + '/' + dateSplit[0] :
                        data;
                }
            },
            {
                "className": "center",
                "data": "VISIT_TIME",
                "render": function (data, type) {
                    var dateSplit = data.split(':');
                    return type === "display" || type === "filter" ?
                        dateSplit[0] + ':' + dateSplit[1] :
                        data;
                }
            }
        ],
        order: [[3, 'desc'], [4, 'desc']]
    });

    // Add event listener for opening and closing details
    $('#testandprotect-table tbody').on('click', 'td.details-control,td.expand', function () {
        var tr = $(this).closest('tr');
        var row = testAndProtectTable.row(tr);

        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            // Open this row
            row.child(formatTestAndProtect(row.data())).show();
            tr.addClass('shown');
        }
    });
}