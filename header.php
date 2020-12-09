<header>
    <nav class="navbar navbar-light bg-light navbar-expand-md bg-faded justify-content-center fixed-top view">
        <a href="<?php echo DOMAIN . ROOT; ?>" class="navbar-brand d-flex w-50 mr-auto"><span>Cara's Artwork</span></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsingNavbar3">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="navbar-collapse collapse w-100 view" id="collapsingNavbar3">
            <ul class="navbar-nav w-100 justify-content-center">
                <li class="nav-item border-hover">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item border-hover">
                    <a class="nav-link" href="listing.php">Gallery</a>
                </li>
                <li class="nav-item border-hover">
                    <a class="nav-link" href="track-and-trace.php">Track & Trace</a>
                </li>
            </ul>
            <ul class="nav navbar-nav ml-auto w-100 justify-content-end">
                <li class="nav-item border-hover">
                    <a class="nav-link" href="admin.php">Admin Area</a>
                </li>
                <?php if (isLoggedIn()) { ?>
                    <li class="nav-item border-hover">
                        <a class="nav-link" href="admin-artwork-add.php">Add Artwork</a>
                    </li>
                    <li class="nav-item border-hover">
                        <a class="nav-link" href="admin.php?logout">Logout</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </nav>
</header>