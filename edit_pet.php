<?php
require_once 'includes/db_connect.php';

$pet_id = $_GET['id'] ?? null;

// 1. If form is submitted, process the update (Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_pet'])) {
    $id = $_POST['pet_id'];
    $owner_id = $_POST['owner_id'];
    $pet_name = $_POST['pet_name'];
    $species = $_POST['species'];
    $breed = $_POST['breed'];
    $birth_date = $_POST['birth_date'];

    $sql = "UPDATE pets SET pet_name = ?, species = ?, breed = ?, birth_date = ? WHERE pet_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$pet_name, $species, $breed, $birth_date, $id]);
    
    // Redirect back to the owner's pet list
    header("Location: manage_pets.php?owner_id=$owner_id&update_success=1");
    exit;
}

// 2. Fetch existing pet data to pre-fill the form
if ($pet_id) {
    $stmt = $pdo->prepare("SELECT * FROM pets WHERE pet_id = ?");
    $stmt->execute([$pet_id]);
    $pet = $stmt->fetch();

    if (!$pet) {
        die("Pet not found.");
    }
} else {
    die("No pet selected.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet - Pet Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden md:max-w-2xl p-6">
        
        <div class="mb-4">
            <a href="manage_pets.php?owner_id=<?= $pet['owner_id'] ?>" class="text-blue-600 hover:underline">&larr; Back to Pet List</a>
        </div>

        <h2 class="text-2xl font-bold mb-4 text-blue-600">Edit Pet Details</h2>
        
        <form action="edit_pet.php" method="POST" class="space-y-4">
            <input type="hidden" name="pet_id" value="<?= $pet['pet_id'] ?>">
            <input type="hidden" name="owner_id" value="<?= $pet['owner_id'] ?>">

            <div>
                <label class="block text-sm font-medium text-gray-700">Pet Name</label>
                <input type="text" name="pet_name" value="<?= htmlspecialchars($pet['pet_name']) ?>" required class="mt-1 block w-full border border-gray-300 rounded-md p-2">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Species</label>
                    <input type="text" name="species" value="<?= htmlspecialchars($pet['species']) ?>" required class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Breed</label>
                    <input type="text" name="breed" value="<?= htmlspecialchars($pet['breed']) ?>" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Birth Date</label>
                <input type="date" name="birth_date" value="<?= htmlspecialchars($pet['birth_date']) ?>" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
            </div>

            <button type="submit" name="update_pet" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition">
                Update Pet
            </button>
        </form>
    </div>
</body>
</html>
