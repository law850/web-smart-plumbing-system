<?php
require 'db.php';

$sql = "
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(128) NOT NULL,
  `data` text NOT NULL,
  `timestamp` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

try {
    $pdo->exec($sql);
    echo "SUCCESS: Sessions table created!";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
