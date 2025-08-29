<?php
// One-time helper: creates tbltrainer if it doesn't exist.
require_once __DIR__ . '/include/config.php';
try {
    $sql = "CREATE TABLE IF NOT EXISTS tbltrainer (
      id int(11) NOT NULL AUTO_INCREMENT,
      name varchar(100) DEFAULT NULL,
      email varchar(100) DEFAULT NULL,
      mobile varchar(45) DEFAULT NULL,
      bio text DEFAULT NULL,
      create_date timestamp NULL DEFAULT current_timestamp(),
      PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $dbh->exec($sql);
    echo "tbltrainer created or already exists.\n";
} catch (Exception $e) {
    echo "Error creating table: " . $e->getMessage() . "\n";
}
