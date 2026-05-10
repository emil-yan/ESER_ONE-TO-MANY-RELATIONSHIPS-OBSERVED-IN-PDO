<?php
// delete_pet.php
require_once 'includes/db_connect.php';

if (isset($_GET['id']) && isset($_GET['owner_id'])) {
    $pet_id = $_GET['id'];
    $owner_id = $_GET['owner_id'];

    $sql = "DELETE FROM pets WHERE pet_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$pet_id]);

    // Redirect back to the owner's pet list
    header("Location: manage_pets.php?owner_id=$owner_id");
    exit;
} else {
    echo "Invalid request.";
}
?>
