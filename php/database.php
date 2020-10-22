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
          `DESCRIPTION`         mediumtext          NOT NULL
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

/* Return an associative array of all artwork in the DB, ordered by Name */
function getArtwork() {
    $conn = getDBConn();

    $query = $conn->prepare("SELECT * FROM `CS312_2_ARTWORK` ORDER BY NAME");

    // Query failed
    if (!$query->execute()) { $conn->close(); return []; }

    $result = $query->get_result();
    if ($result->num_rows == 0) { $conn->close(); return []; }

    $conn->close();
    return $result->fetch_all(MYSQLI_ASSOC);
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

    $insert = $conn->prepare("INSERT INTO `CS312_2_ORDER` (ARTWORK_ID, F_NAME, S_NAME, PHONE_NUMBER, EMAIL, ADDRESS_1, ADDRESS_2, ADDRESS_CITY, ADDRESS_COUNTRY, ADDRESS_POSTCODE) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $insert->bind_param("isssssssss", $artwork_id, $f_name, $s_name, $phone_number, $email, $address_1, $address_2, $address_city, $address_country, $address_postcode);

    if (!$insert->execute()) {
        $conn->close();
        return false;
    }

    $conn->close();
    return $insert->insert_id;
}

/* Return an associative array of all artwork orders in the DB, ordered by ID */
function getArtworkOrders() {
    $conn = getDBConn();

    $query = $conn->prepare("SELECT * FROM `CS312_2_ORDER` JOIN `CS312_2_ARTWORK` ON CS312_2_ORDER.ARTWORK_ID = CS312_2_ARTWORK.ARTWORK_ID");

    // Query failed
    if (!$query->execute()) { $conn->close(); return []; }

    $result = $query->get_result();
    if ($result->num_rows == 0) { $conn->close(); return []; }

    $conn->close();
    return $result->fetch_all(MYSQLI_ASSOC);
}

initTable();
