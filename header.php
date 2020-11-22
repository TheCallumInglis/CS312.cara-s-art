<header>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <a class="navbar-brand" href="index.php">Cara's Artwork</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="listing.php">Listings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="track-and-trace.php">Track & Trace</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin.php">Admin Area</a>
                </li>
                <?php if (isLoggedIn()) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-artwork-add.php">Add Artwork</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?logout">Logout</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </nav>
</header>