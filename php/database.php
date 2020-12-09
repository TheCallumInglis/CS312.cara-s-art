<?php

/* Establish Database Connection */
function getDBConn() {
    $conn = new mysqli(DATABASE['HOST'], DATABASE['USERNAME'], DATABASE['PASSWORD'], DATABASE['DB']);

    if ($conn->connect_error) {
        die("Failed to establish Database connection - " . $conn->connect_error);
    }

    return $conn;
}


/* Create table in DB if it doesn't already exist */
function initTable() {
    $conn = getDBConn();

    $create = $conn->prepare("
        CREATE TABLE IF NOT EXISTS `CS312_2_ARTWORK` (
          `ARTWORK_ID`          int                 NOT NULL    PRIMARY KEY AUTO_INCREMENT,
          `NAME`                varchar(255)        NOT NULL,
          `DATE_COMPLETION`     datetime            NOT NULL,
          `WIDTH`               double              NOT NULL comment 'mm',
          `HEIGHT`              double              NOT NULL comment 'mm',
          `PRICE`               double              NOT NULL comment '£',
          `DESCRIPTION`         mediumtext          NOT NULL,
          `IMAGE_TYPE`          VARCHAR(30)         NOT NULL,
          `IMAGE`               LONGBLOB            NULL,
          `IMAGE_SOURCE`        VARCHAR(1000)       NULL
        )"
    );
    if (!$create->execute()) {  die("Failed to create CS312_2_ARTWORK table in database - " . $create->error);  }

    $create = $conn->prepare("
        CREATE TABLE IF NOT EXISTS `CS312_2_ORDER` (
          `ORDER_ID`            int             NOT NULL    PRIMARY KEY AUTO_INCREMENT,
          `ORDER_DATE`          datetime        NOT NULL,
          `ARTWORK_ID`          int             NOT NULL,
          `F_NAME`              varchar(60)     NOT NULL,
          `S_NAME`              varchar(60)     NOT NULL,
          `PHONE_NUMBER`        varchar(15)     NOT NULL,
          `EMAIL`               varchar(320)    NOT NULL,
          `ADDRESS_1`           varchar(100)    NOT NULL,
          `ADDRESS_2`           varchar(100)    NOT NULL,
          `ADDRESS_CITY`        varchar(100)    NOT NULL,
          `ADDRESS_COUNTRY`     varchar(100)    NOT NULL,
          `ADDRESS_POSTCODE`    varchar(10)     NOT NULL,
          FOREIGN KEY (ARTWORK_ID) REFERENCES CS312_2_ARTWORK(ARTWORK_ID)
        )   
    ");
    if (!$create->execute()) { die("Failed to create CS312_2_ORDER table in database - " . $create->error); }

    $create = $conn->prepare("
        CREATE TABLE IF NOT EXISTS `CS312_2_PROTECT` ( 
            `PROTECT_ID`        INT             NOT NULL    PRIMARY KEY AUTO_INCREMENT, 
            `CREATED`           DATETIME        NOT NULL, 
            `F_NAME`            VARCHAR(60)     NOT NULL, 
            `S_NAME`            VARCHAR(60)     NOT NULL, 
            `PHONE_NUMBER`      VARCHAR(15)     NOT NULL, 
            `ADDRESS_1`         VARCHAR(100)    NOT NULL, 
            `ADDRESS_2`         VARCHAR(100)    NOT NULL, 
            `ADDRESS_CITY`      VARCHAR(100)    NOT NULL, 
            `ADDRESS_COUNTRY`   VARCHAR(100)    NOT NULL, 
            `ADDRESS_POSTCODE`  VARCHAR(100)    NOT NULL, 
            `VISIT_DATE`        DATE            NOT NULL, 
            `VISIT_TIME`        TIME            NOT NULL
        )
    ");
    if (!$create->execute()) { die("Failed to create CS312_2_PROTECT table in database - " . $create->error); }

    $conn->close();
}

/* Return the number of artpieces in the database */
function getNumArtwork() {
    $conn = getDBConn();
    $sql = "SELECT COUNT(ARTWORK_ID) AS NUM_ARTWORK FROM CS312_2_ARTWORK;";
    $query = $conn->prepare($sql);
    $query->execute();
    $result = $query->get_result();
    $conn->close();
    return $result->fetch_assoc()["NUM_ARTWORK"];
}

/* Return an associative array of all artwork in the DB, ordered by Name */
function getArtwork($minimal = false, $highlightPopular = false) {
    $conn = getDBConn();

    if ($minimal) {
        $sql = "
            SELECT ARTWORK_ID, NAME, DATE_COMPLETION, WIDTH, HEIGHT, PRICE, DESCRIPTION
            FROM `CS312_2_ARTWORK` ORDER BY NAME";

    } else {
        $sql = "SELECT * FROM `CS312_2_ARTWORK` ORDER BY NAME";
    }

    $query = $conn->prepare($sql);

    // Query failed
    if (!$query->execute()) { $conn->close(); return []; }

    $result = $query->get_result();
    if ($result->num_rows == 0) { $conn->close(); return []; }

    $conn->close();

    $artwork = $result->fetch_all(MYSQLI_ASSOC);

    if ($highlightPopular) {
        for ($i=0; $i < sizeof($artwork); $i++) {
            $artwork[$i]["POPULAR"] =  (isArtworkPopular($artwork[$i]));
        }
    }

    return $artwork;
}

function getArtworkByID($artwork_id) {
    $conn = getDBConn();

    $query = $conn->prepare("SELECT * FROM `CS312_2_ARTWORK` WHERE ARTWORK_ID = ?");
    $query->bind_param("i", $artwork_id);

    // Query failed
    if (!$query->execute()) { $conn->close(); return null; }

    $result = $query->get_result();
    if ($result->num_rows !== 1) { $conn->close(); return null; }

    $conn->close();
    return $result->fetch_assoc();
}

/* Create an artwork order & save to DB. Return false on error, otherwise Order No */
function createArtworkOrder($artwork_id, $f_name, $s_name, $phone_number, $email, $address_1, $address_2, $address_city, $address_country, $address_postcode) {
    $conn = getDBConn();

    $order_date = date("Y-m-d H:i:s");

    $insert = $conn->prepare("INSERT INTO `CS312_2_ORDER` (ARTWORK_ID, ORDER_DATE, F_NAME, S_NAME, PHONE_NUMBER, EMAIL, ADDRESS_1, ADDRESS_2, ADDRESS_CITY, ADDRESS_COUNTRY, ADDRESS_POSTCODE) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $insert->bind_param("issssssssss", $artwork_id, $order_date, $f_name, $s_name, $phone_number, $email, $address_1, $address_2, $address_city, $address_country, $address_postcode);

    if (!$insert->execute()) {
        $conn->close();
        return false;
    }

    $conn->close();
    return $insert->insert_id;
}

/* Return an associative array of all artwork orders in the DB, ordered by ID */
function getArtworkOrders($minimal = false) {
    $conn = getDBConn();

    if ($minimal) {
        $sql = "
            SELECT ORDERS.*, ARTWORK.ARTWORK_ID, ARTWORK.NAME, ARTWORK.DATE_COMPLETION, ARTWORK.WIDTH, ARTWORK.HEIGHT, ARTWORK.PRICE, ARTWORK.DESCRIPTION,
                   CONCAT(ORDERS.F_NAME, ' ', ORDERS.S_NAME) AS CUSTOMER_NAME,
                   CONCAT(ORDERS.ADDRESS_1, '<br>', ORDERS.ADDRESS_2, '<br>', ORDERS.ADDRESS_CITY, '<br>', ORDERS.ADDRESS_COUNTRY, '<br>', ORDERS.ADDRESS_POSTCODE) AS ADDRESS
            FROM `CS312_2_ORDER` AS ORDERS JOIN `CS312_2_ARTWORK` AS ARTWORK ON ORDERS.ARTWORK_ID = ARTWORK.ARTWORK_ID";
    } else {
        $sql = "SELECT * FROM `CS312_2_ORDER` JOIN `CS312_2_ARTWORK` ON CS312_2_ORDER.ARTWORK_ID = CS312_2_ARTWORK.ARTWORK_ID";
    }

    $query = $conn->prepare($sql);

    // Query failed
    if (!$query->execute()) { $conn->close(); return []; }

    $result = $query->get_result();
    if ($result->num_rows == 0) { $conn->close(); return []; }

    $conn->close();
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Return array of most popular pieces of art, based on number of orders
 * @param $target_population boolean Do we require a minimum number of images?
 * @param $min_images int Minimum number of images required
 * @return array Popular Artwork
 */
function getMostPopularArtwork($target_population = true, $min_images = 4) {
    $conn = getDBConn();
    $select = "SELECT ORDERS.ARTWORK_ID, COUNT(ORDERS.ARTWORK_ID) AS NUM_SALES
                FROM CS312_2_ORDER AS ORDERS
                GROUP BY ORDERS.ARTWORK_ID ORDER BY NUM_SALES DESC
                LIMIT 4";
    $result = $conn->query($select)->fetch_all(MYSQLI_ASSOC);;
    $conn->close();

    // Highlight popular images
    for ($i=0; $i < sizeof($result); $i++) {
       $result[$i]["POPULAR"] = true;
    }

    if ($target_population) {
        // Ensure we always have at least $min_images images (if < $min_images images in DB choose that number)
        $MIN_IMAGES = min($min_images, sizeof(getArtwork()));

        while (sizeof($result) < $MIN_IMAGES) {
            $exists = false;
            $random = getRandomArtwork();

            // Ensure we are not including the same artwork twice
            foreach ($result as $a) {
                if ($a["ARTWORK_ID"] == $random["ARTWORK_ID"]) {
                    $exists = true;
                    break;
                }
            }

            if (!$exists) {
                array_push($result, $random);
            }
        }
    }

    return $result;
}

function isArtworkPopular($artwork) {
    if (isset($artwork["POPULAR"]) && $artwork["POPULAR"]) {
        return true;
    }

    foreach(getMostPopularArtwork(0) as $popularArtwork) {
        if ($artwork["ARTWORK_ID"] == $popularArtwork["ARTWORK_ID"]) {
            return true;
        }
    }

    return false;
}

function getNumberOrdersForArtwork($artwork, $min_date, $max_date = null) {
    $min_date = date("Y-m-d H:i:s", strtotime($min_date));
    $max_date = ($max_date == null) ? date("Y-m-d H:i:s") : (date("Y-m-d H:i:s", strtotime($max_date)));

    $conn = getDBConn();
    $sql = "SELECT COUNT(ORDERS.ARTWORK_ID) AS NUM_SALES
                FROM CS312_2_ORDER AS ORDERS
                WHERE 
                      ORDERS.ARTWORK_ID = ? AND
                      ORDER_DATE >= ? AND
                      ORDER_DATE <= ?";

    $query = $conn->prepare($sql);
    $query->bind_param("iss", $artwork["ARTWORK_ID"], $min_date, $max_date);

    // Query failed
    if (!$query->execute()) { $conn->close(); return []; }

    $result = $query->get_result();
    if ($result->num_rows == 0) { $conn->close(); return []; }

    $conn->close();
    return $result->fetch_assoc()["NUM_SALES"];
}

/* From all of our artwork, return one at random */
function getRandomArtwork() {
    $artwork = getArtwork();

    while (true) {
        $randInt = rand(1,sizeof($artwork)) - 1;

        if (isset($artwork[$randInt])) {
            return $artwork[$randInt];
        }
    }

    return [];
}

function createArtwork($name, $date_completed, $width, $height, $price, $description, $image_type, $image, $image_source) {
    $conn = getDBConn();

    $sql = $conn->prepare("INSERT INTO CS312_2_ARTWORK (NAME, DATE_COMPLETION, WIDTH, HEIGHT, PRICE, DESCRIPTION, IMAGE_TYPE, IMAGE, IMAGE_SOURCE) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $sql->bind_param("sssssssss", $name, $date_completed, $width, $height, $price, $description, $image_type, $image, $image_source);

    if (!$sql->execute()) {
        $conn->close();
        return false;
    }

    $conn->close();
    return $sql->insert_id;
}

/* Save Test & Protect details to DB. Return false on error, otherwise record ID */
function saveTrackAndTrace($f_name, $s_name, $phone_number, $address_1, $address_2, $address_city, $address_country, $address_postcode, $visit_date, $visit_time) {
    $time_now   = date("Y-m-d H:i:s");
    $visit_date = date("Y-m-d", strtotime($visit_date));
    $visit_time = date("H:i:s", strtotime($visit_time));

    $conn = getDBConn();

    $insert = $conn->prepare("INSERT INTO `CS312_2_PROTECT` (CREATED, F_NAME, S_NAME, PHONE_NUMBER, ADDRESS_1, ADDRESS_2, ADDRESS_CITY, ADDRESS_COUNTRY, ADDRESS_POSTCODE, VISIT_DATE, VISIT_TIME) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $insert->bind_param("sssssssssss", $time_now, $f_name, $s_name, $phone_number, $address_1, $address_2, $address_city, $address_country, $address_postcode, $visit_date, $visit_time);

    if (!$insert->execute()) {
        $conn->close();
        return false;
    }

    $conn->close();
    return $insert->insert_id;
}

/* Return an associative array of all track & Trace contacts in the DB, ordered by ID */
function getTrackAndTrace($minimal = false) {
    $conn = getDBConn();

    if ($minimal) {
        $sql = "SELECT 
                    PROTECT_ID, CREATED, PHONE_NUMBER, VISIT_DATE, VISIT_TIME, 
                    CONCAT(F_NAME, ' ', S_NAME) AS CUSTOMER_NAME,
                    CONCAT(ADDRESS_1, '<br>', ADDRESS_2, '<br>', ADDRESS_CITY, '<br>', ADDRESS_COUNTRY, '<br>', ADDRESS_POSTCODE) AS ADDRESS
                FROM `CS312_2_PROTECT` 
                ORDER BY VISIT_DATE, VISIT_TIME";
    } else {
        $sql = "SELECT * FROM `CS312_2_PROTECT`";
    }

    $query = $conn->prepare($sql);

    // Query failed
    if (!$query->execute()) { $conn->close(); return []; }

    $result = $query->get_result();
    if ($result->num_rows == 0) { $conn->close(); return []; }

    $conn->close();
    return $result->fetch_all(MYSQLI_ASSOC);
}