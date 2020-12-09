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

/* Populate tables with dummy data */
function populateTable() {
    $conn = getDBConn();

    $insert = $conn->prepare("INSERT INTO `CS312_2_ARTWORK` (NAME, DATE_COMPLETION, WIDTH, HEIGHT, PRICE, DESCRIPTION) VALUES (?, ?, ?, ?, ?, ?)");

    $artwork = [
        ["Name 1", "2020-10-21 00:00:00", 1600, 900, 89.99, "Fusce eu finibus libero. Aenean suscipit, est a mattis volutpat, nulla quam pellentesque metus, in feugiat lorem tellus vel ipsum. Donec ac condimentum arcu, id lobortis turpis. Donec in urna ante. Donec tincidunt urna commodo enim sollicitudin, varius fringilla augue pulvinar. Integer faucibus posuere diam eu bibendum. Integer cursus lacus sollicitudin turpis suscipit, a laoreet mi ullamcorper. Donec eget lacus eleifend orci aliquet molestie ut pharetra ipsum. Maecenas enim nunc, euismod id ipsum non, pellentesque lobortis ante. Nulla non ultrices magna. Pellentesque venenatis sed nisl in tincidunt."],
        ["Name 2", "2020-01-01 00:00:00", 2340, 2340, 199.99, "Integer egestas urna eget tincidunt finibus. Morbi a felis commodo, egestas tellus non, rutrum lorem. Sed lacus lorem, rhoncus quis dapibus eu, sollicitudin sed odio. Ut ut lacinia tellus. Duis ullamcorper tortor turpis, non porttitor urna mollis consectetur. Duis quis placerat lectus. Morbi sodales aliquet metus nec faucibus. Phasellus eleifend diam purus, a porta erat luctus vitae. Quisque sed sem sollicitudin, efficitur ante et, gravida eros. Proin sodales fringilla ornare. Nam ultricies finibus nisi ut fringilla."],
        ["Name 3", "2020-03-21 00:00:00", 1600, 900, 9.99, "Etiam mi leo, ornare quis iaculis a, fermentum quis libero. Suspendisse lobortis ex quis hendrerit tincidunt. Nulla sit amet ex eget mi congue faucibus a vestibulum sem. Integer ut nibh ornare, cursus tortor vel, fringilla massa. Praesent metus enim, iaculis id risus id, ornare porta tellus. Nullam sollicitudin libero quis nunc molestie, a aliquam tortor placerat. Aenean ut dolor augue. Curabitur sodales venenatis turpis, at fringilla tortor rutrum accumsan. Quisque scelerisque, dolor et cursus porta, augue odio aliquam turpis, eu congue velit neque tincidunt nisi. Aenean felis est, laoreet id purus nec, porta rutrum diam. Pellentesque in sapien tincidunt neque porta ultricies. Fusce commodo, tortor ut hendrerit pharetra, tortor lorem scelerisque turpis, vitae fringilla nisi arcu quis quam. Curabitur et ullamcorper lacus. Nulla sed pulvinar eros. Curabitur porta magna lorem, ut rutrum dolor ultrices malesuada."],
        ["Name 4", "2020-05-18 00:00:00", 464, 400, 4.49, "Sed maximus aliquam orci vel malesuada. Praesent eleifend eleifend nisl, ac malesuada tortor fermentum vitae. Maecenas malesuada neque justo, in consectetur sem fringilla tincidunt. Aliquam tincidunt, libero vel luctus porttitor, massa orci ultrices ante, et commodo arcu leo et lacus. Sed purus nisl, vehicula in lacinia non, vestibulum eu massa. Mauris sagittis ex vel justo interdum luctus. Cras commodo eleifend risus et convallis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed sodales, leo vel molestie varius, magna sapien ornare purus, et eleifend tortor tellus in ex. Nullam pulvinar, felis in tristique tempus, ante neque pharetra mi, vel sodales augue sem suscipit odio."],
        ["Name 5", "2000-12-20 00:00:00", 652, 7653, 18000, "Quisque pharetra ac tellus varius consequat. Sed bibendum ligula lacinia nunc dictum dapibus. Integer consectetur odio sit amet enim gravida feugiat. Quisque laoreet enim nec massa consectetur tincidunt. Curabitur tincidunt lectus nec nisi sollicitudin varius. Donec porta semper turpis, sollicitudin rutrum sem ornare at. Vestibulum nec dictum tortor. Integer accumsan, ligula quis sagittis viverra, metus eros congue ipsum, vel varius dolor lorem eu metus. Curabitur lobortis lobortis orci ac pellentesque. Ut ullamcorper ipsum accumsan turpis accumsan suscipit quis id lectus."],
        ["Name 6", "2019-12-31 00:00:00", 3246, 346, 45, "Duis eget efficitur eros. Proin diam purus, sollicitudin eget ligula in, euismod imperdiet diam. Nam finibus vestibulum lacus, imperdiet tristique massa iaculis ut. Duis ac lorem vestibulum, venenatis est et, bibendum purus. Nullam sollicitudin, odio a fermentum ultrices, urna augue elementum augue, vel lobortis dolor dolor sit amet ipsum. Fusce suscipit, nunc vel ultricies aliquet, nisl nunc consectetur ipsum, ut consequat ligula dui tempor libero. In nec libero turpis."],
        ["Name 7", "2020-10-01 00:00:00", 234, 346, 9.99, "Fusce volutpat tristique lectus vitae lacinia. Nullam dictum lacinia enim, quis congue purus pharetra vitae. Curabitur eleifend dolor et cursus elementum. Nullam euismod ante quis posuere luctus. Donec et enim sit amet dolor ultrices tempor. Suspendisse ac dui eget dolor consectetur tincidunt. Proin a lacus laoreet, dapibus tellus suscipit, interdum nisl. Integer molestie neque id nisl sagittis, non gravida erat congue. Praesent ut arcu faucibus, bibendum mi ac, molestie arcu. Nunc vitae ipsum luctus est molestie ullamcorper. Donec volutpat nulla nec ultrices consectetur. Suspendisse finibus euismod fermentum. Sed dictum, enim ut ornare vehicula, orci tellus posuere dolor, at accumsan leo massa a dolor. Aliquam turpis odio, semper quis eleifend ac, tristique et nibh. Nullam porttitor convallis lorem blandit dignissim. Nunc rutrum ultricies odio, eu ultricies velit facilisis eu."],
        ["Name 8", "2020-09-01 00:00:00", 763, 2345, 149.99, "Etiam ac molestie quam. Praesent erat nisl, sollicitudin eu nibh eget, dignissim ultrices augue. Nunc varius dignissim ultricies. Nunc cursus eget nisi id euismod. Maecenas elementum elit malesuada, blandit libero nec, tincidunt eros. Vestibulum varius fermentum tellus vel vehicula. Maecenas lacinia ligula non purus condimentum, id imperdiet tellus fermentum. Mauris sed diam in arcu tempor tempus. Sed nec metus felis. Pellentesque quis bibendum dolor. Aenean nec leo ut nibh dapibus ornare."],
        ["Name 9", "2020-09-11 00:00:00", 260, 250, 255, "Integer nulla ex, ullamcorper nec iaculis id, lacinia a leo. Nulla facilisi. Phasellus eget interdum neque. Sed euismod gravida nulla at tempus. Sed at tincidunt lacus, eget bibendum risus. Quisque convallis mi velit, sit amet iaculis augue suscipit a. Phasellus et mattis justo. Vestibulum ligula mi, tempor in dictum eget, finibus pellentesque eros. Integer malesuada ornare fermentum. Praesent hendrerit suscipit volutpat. Vivamus facilisis pellentesque nisl. Sed pellentesque ex sit amet tincidunt blandit. Etiam varius augue sed faucibus ullamcorper. Aliquam lacinia condimentum sagittis. Mauris tempus nulla at dolor bibendum ornare tincidunt et ex. Aenean quis vehicula massa."],
        ["Name 10", "2020-10-01 00:00:00", 280, 270, 275, "Nullam venenatis tellus nisl, ut facilisis urna lacinia nec. Phasellus iaculis metus vulputate, pulvinar nulla at, commodo justo. Nam nec nisl non ligula faucibus mollis. Sed vel leo eget est malesuada interdum. Nulla a enim dui. Cras sodales vehicula arcu ac iaculis. Proin feugiat vestibulum magna, eget aliquet risus. Aliquam vulputate purus et tincidunt lacinia. Duis efficitur eget magna id ultricies. Maecenas purus libero, sodales sed finibus ut, maximus vel velit. Aliquam porttitor nunc libero. Praesent non massa in libero mollis laoreet. Quisque porttitor, augue sit amet lobortis imperdiet, sem est elementum metus, eget semper nisi orci nec mi. Proin non consectetur orci, hendrerit consequat enim. Etiam dignissim nunc et diam dictum cursus. Nam rhoncus nec erat ut sollicitudin."],
        ["Name 11", "2020-08-01 00:00:00", 300, 290, 295, "Donec vestibulum neque diam, sed faucibus sem congue vel. Morbi sit amet orci a felis faucibus varius id ac nunc. Sed placerat faucibus quam, eu placerat diam vulputate tincidunt. Nunc eleifend, tellus sed finibus sagittis, felis metus posuere mauris, vel molestie nisl elit vel lectus. Morbi sed justo consequat, dignissim felis ac, tristique nibh. Fusce vel libero quis ligula condimentum vehicula ac dictum mi. Vestibulum ut finibus tellus. Mauris vestibulum nisl et lectus condimentum, et ornare sem venenatis. Praesent euismod ligula at leo venenatis, eget laoreet purus pellentesque."],
        ["Name 12", "2020-07-01 00:00:00", 320, 310, 325, "Donec a tristique nisi. Vestibulum condimentum sagittis est, vitae scelerisque odio. Aliquam vitae nulla sit amet justo sollicitudin dictum id vel turpis. Quisque id dolor vitae turpis tristique fringilla quis ut dolor. Praesent tristique ex sit amet eros fermentum, nec tristique nibh tempus. Etiam aliquam turpis ac diam imperdiet molestie. Maecenas finibus varius enim sit amet consectetur. Proin ultricies eu ex quis auctor. Nam ultricies dolor a nibh ullamcorper euismod sed ut metus."],
        ["Name 13", "2020-06-01 00:00:00", 340, 330, 325, "Maecenas viverra placerat dolor, sed convallis velit semper at. Ut vel interdum eros, vitae dignissim tortor. Praesent rhoncus commodo sem, a aliquet libero mollis nec. Donec id lacus metus. Praesent ultricies, nulla vel cursus elementum, leo elit porta tellus, eget tincidunt ligula dui id nisl. Proin vehicula accumsan massa. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Quisque ullamcorper tortor augue, auctor fermentum diam porta at. Donec blandit tincidunt arcu sed pellentesque. Vivamus consequat quis neque sit amet euismod. Proin imperdiet ligula at scelerisque faucibus. Vestibulum in ornare velit. Aenean eu ante in dui sollicitudin auctor sed eget tellus. Nunc porttitor ornare tortor nec consequat."],
        ["Name 14", "2020-05-01 00:00:00", 360, 350, 355, "Aliquam fringilla leo nec euismod accumsan. Suspendisse facilisis mauris augue, iaculis consectetur leo molestie et. Vivamus ut libero urna. Proin nec nulla ipsum. Proin vitae nisl id risus tristique tempus. Sed laoreet feugiat libero maximus cursus. Maecenas finibus cursus felis fringilla pulvinar. Donec auctor pellentesque risus, sed euismod eros volutpat vel. Maecenas ornare turpis nisi, quis ornare risus auctor et. Morbi in risus condimentum, consequat lectus et, mollis dolor. Curabitur eu turpis eros."],
        ["Name 15", "2020-04-01 00:00:00", 380, 370, 375, "Nullam imperdiet dolor id molestie feugiat. Morbi egestas convallis tortor a sodales. Pellentesque euismod finibus justo, a elementum tellus. Maecenas id sapien vitae nisl molestie lacinia ut id metus. Sed dignissim ligula quis nisi tempus, ac vulputate metus mattis. Curabitur porta leo a faucibus tempor. Quisque non libero sem. Pellentesque ultrices arcu in justo egestas fringilla. Vivamus accumsan pretium dolor, in porttitor nulla. In vitae quam ut lacus aliquam tincidunt. Nullam magna elit, placerat a imperdiet nec, finibus eget tellus. Morbi eget quam ligula. Sed aliquam, lorem sit amet tincidunt imperdiet, lectus mi vehicula sem, auctor efficitur dolor arcu a magna."],
        ["Name 16", "2020-03-01 00:00:00", 400, 390, 395, "Morbi viverra tincidunt metus et mattis. Quisque a tortor ligula. Nunc faucibus tortor orci, in convallis mi viverra et. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Maecenas in interdum magna. Nunc ornare mauris ex, in ultricies est viverra eget. Cras pretium lorem sapien, vitae lobortis libero vehicula id. Aliquam egestas tempus rhoncus. Maecenas sed magna nec purus imperdiet condimentum vel vitae felis. Aenean sed sem vel orci sodales pulvinar. Mauris scelerisque libero arcu, at ultricies quam vestibulum eu. Duis quis sem sit amet libero euismod ultrices eget quis nulla."],
    ];

    foreach ($artwork as $a) {
        $insert->bind_param("ssddds", $a[0], $a[1], $a[2], $a[3], $a[4], $a[5]);
        $insert->execute();

        if (sizeof($insert->error_list) > 0) {
            $conn->close();
            return false;
        }
    }

    $conn->close();
    return true;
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