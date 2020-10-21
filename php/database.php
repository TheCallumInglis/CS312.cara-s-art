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

    if (!$create->execute()) {
        die("Failed to create table in database - " . $create->error);
    }
}

initTable();
