<div id="carouselPopular" class="carousel slide" data-ride="carousel">
    <!-- Display up to the top artworks based on number of orders -->
<!--    @TODO Popular tags -->
    <div class="carousel-inner">
        <?php
            $mostPopularArtwork = getMostPopularArtwork();
            $numImages = count($mostPopularArtwork);

            $carouselActive = "active";
            foreach ($mostPopularArtwork as $mostPopular) {
                $artwork = getArtworkByID($mostPopular["ARTWORK_ID"]);
        ?>
                <div class="carousel-item <?php echo $carouselActive; ?> popular-ribbon-box">
                    <?php getArtworkImage($artwork, true); ?>
                    <?php if (isset($mostPopular["POPULAR"])) { ?> <div class="popular-ribbon no-spacing"><span>Popular</span></div> <?php } ?>
                    <div class="carousel-caption">
                        <h1><?php echo $artwork["NAME"]; ?></h1>
                        <p><?php echo trimDescription($artwork["DESCRIPTION"], 150); ?></p>
                        <p><a class="btn btn-lg btn-warning" href="listing-view.php?artwork=<?php echo $artwork["ARTWORK_ID"]; ?>">Order Now</a></p>
                    </div>
                </div>
        <?php
                $carouselActive = "";
            }
        ?>
    </div>

    <!-- Display appropriate number of indicators -->
    <ol class="carousel-indicators">
        <?php
            for($i=0; $i < $numImages; $i++) {
                $active = ($i == 0 ? "class='active'" : "");
                echo "<li data-target='#carouselExampleIndicators' data-slide-to='{$i}' {$active}></li>";
            }
        ?>
    </ol>

    <a class="carousel-control-prev" href="#carouselPopular" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselPopular" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
</div>

