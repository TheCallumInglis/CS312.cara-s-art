<div class="d-flex flex-column flex-md-row align-items-center p-3 px-md-4 mb-3 bg-white border-bottom shadow-sm">
    <h5 class="my-0 mr-md-auto font-weight-normal"><a href="index.php" class="nav-link">Cara's Artwork</a></h5>
    <nav class="my-2 my-md-0 mr-md-3">
        <a class="p-2 text-dark" href="listing.php">Listings</a>
        <a class="p-2 text-dark" href="track-and-trace.php">Track & Trace</a>
        <a class="btn btn-outline-primary" href="admin.php">Admin Area</a>

        <?php if (isLoggedIn()) { ?>
            <a class="btn btn-outline-primary" href="admin-artwork-add.php">Add Artwork</a>
            <a class="btn btn-outline-secondary" href="admin.php?logout">Logout</a>
        <?php } ?>
    </nav>
</div>