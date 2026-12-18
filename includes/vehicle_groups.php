<?php
// includes/vehicle_groups.php
require_once __DIR__ . '/../config/database.php';

/**
 * Ambil semua golongan kendaraan
 */
function getAllVehicleGroups() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM vehicle_groups ORDER BY id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Ambil satu golongan berdasarkan ID
 */
function getVehicleGroup($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM vehicle_groups WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Ambil harga kendaraan untuk golongan dan kelas tertentu
 */
function getVehiclePrice($group_id, $service_class) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM vehicle_groups WHERE id = ?");
    $stmt->execute([$group_id]);
    $group = $stmt->fetch();
    if (!$group) return 0;

    if ($service_class === 'express') {
        return $group['price_express'];
    } else {
        return $group['price_reguler']; // default reguler
    }
}
?>