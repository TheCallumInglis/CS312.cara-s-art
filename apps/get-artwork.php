<?php
// Ref: https://datatables.net/manual/server-side

require_once("../php/config.php");
header('Content-Type: application/json');

// Get all artwork
$artwork = getArtwork(true, true);

// Apply search filter (Only field that can be searched is Name)
$search = $_POST["search"]["value"];
if (!empty($search)) {
    $artwork = array_filter($artwork, function ($var) use ($search) {
        return (stripos($var["NAME"], $search) !== FALSE);
    });
}

// Apply ordering (Only field that can be ordered is Name)
if (isset($_POST["order"]["0"]["dir"])) {
    $order = ($_POST["order"]["0"]["dir"] == "asc") ? SORT_ASC : SORT_DESC;
} else { $order = SORT_ASC; }
array_multisort( array_column($artwork, "NAME"), $order, $artwork );

// Build up response
$response = array();
$response["draw"] =  intval((isset($_POST["draw"]) ? $_POST["draw"] : 0));
$response["recordsTotal"] = getNumArtwork();
$response["recordsFiltered"] = sizeof($artwork);
$response["data"] = array_slice($artwork, $_POST["start"], $_POST["start"] + $_POST["length"]); // Filter to correct number of fields per page

echo json_encode($response);
?>