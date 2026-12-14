<?php
require 'db.php';

$sql = "
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Admin Smart plumbing', 'simiyulawrence176@gmail.com', '07123456789', '\$2y\$10\$Fq27qPkjRfdkSKHRNv6z9OEpDCsrQMJ5OFX4ajUH7vwc9TKEgQ/5C', 'admin', '2026-09-21 10:48:33')
ON DUPLICATE KEY UPDATE `name`='Admin Smart plumbing', `password_hash`='\$2y\$10\$Fq27qPkjRfdkSKHRNv6z9OEpDCsrQMJ5OFX4ajUH7vwc9TKEgQ/5C', `role`='admin';
";

try {
    $pdo->exec($sql);
    echo "SUCCESS: Admin data imported!";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
