<?php
require_once 'includes/db_connect.php';

// 1. Handle Pet Insertion (Create)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_pet'])) {
    $owner_id = $_POST['owner_id'];
    $pet_name = $_POST['pet_name'];
    $species = $_POST['species'];
    $breed = $_POST['breed'];
    $birth_date = $_POST['birth_date'];

    $sql = "INSERT INTO pets (owner_id, pet_name, species, breed, birth_date) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$owner_id, $pet_name, $species, $breed, $birth_date]);
    
    // Redirect to avoid form resubmission and show the updated list
    header("Location: manage_pets.php?owner_id=$owner_id&success=1");
    exit;
}

// 2. Fetch all owners for the dropdown menu
$owners_stmt = $pdo->query("SELECT * FROM owners ORDER BY first_name ASC");
$owners = $owners_stmt->fetchAll();

// 3. Fetch pets if a specific owner is selected (Read)
$selected_owner_id = $_GET['owner_id'] ?? ($_POST['owner_id'] ?? null);
$pets = [];
if ($selected_owner_id) {
    $pets_stmt = $pdo->prepare("SELECT * FROM pets WHERE owner_id = ? ORDER BY pet_id DESC");
    $pets_stmt->execute([$selected_owner_id]);
    $pets = $pets_stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pets - Pet Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto">
        
        <div class="mb-6">
            <a href="index.php" class="text-blue-600 hover:underline">&larr; Back to Owner Registration</a>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                Pet added successfully!
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="bg-white rounded-xl shadow-md p-6 col-span-1 h-fit">
                <h2 class="text-xl font-bold mb-4 text-blue-600">Add a Pet</h2>
                
                <form action="manage_pets.php" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Select Owner</label>
                        <select name="owner_id" required class="mt-1 block w-full border border-gray-300 rounded-md p-2 bg-white" onchange="window.location.href='manage_pets.php?owner_id='+this.value">
                            <option value="" disabled <?= !$selected_owner_id ? 'selected' : '' ?>>-- Choose an Owner --</option>
                            <?php foreach ($owners as $owner): ?>
                                <option value="<?= $owner['owner_id'] ?>" <?= ($selected_owner_id == $owner['owner_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($owner['first_name'] . ' ' . $owner['last_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pet Name</label>
                        <input type="text" name="pet_name" required class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Species</label>
                            <input type="text" name="species" placeholder="e.g. Dog, Cat" required class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Breed</label>
                            <input type="text" name="breed" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Birth Date</label>
                        <input type="date" name="birth_date" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    </div>

                    <button type="submit" name="add_pet" class="w-full bg-green-600 text-white font-bold py-2 px-4 rounded hover:bg-green-700 transition">
                        Save Pet
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 col-span-2">
                <h2 class="text-xl font-bold mb-4 text-gray-800">Registered Pets</h2>
                
                <?php if (!$selected_owner_id): ?>
                    <p class="text-gray-500 italic">Please select an owner from the dropdown to view their pets.</p>
                <?php elseif (empty($pets)): ?>
                    <p class="text-gray-500 italic">This owner currently has no pets registered.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-800 text-white">
                                <tr>
                                    <th class="py-2 px-4 text-left">Pet Name</th>
                                    <th class="py-2 px-4 text-left">Species</th>
                                    <th class="py-2 px-4 text-left">Breed</th>
                                    <th class="py-2 px-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                <?php foreach ($pets as $pet): ?>
                                    <tr class="border-b">
                                        <td class="py-2 px-4"><?= htmlspecialchars($pet['pet_name']) ?></td>
                                        <td class="py-2 px-4"><?= htmlspecialchars($pet['species']) ?></td>
                                        <td class="py-2 px-4"><?= htmlspecialchars($pet['breed']) ?></td>
                                        <td class="py-2 px-4 text-center space-x-2">
                                            <a href="edit_pet.php?id=<?= $pet['pet_id'] ?>" class="text-blue-500 hover:underline text-sm">Edit</a>
                                            <a href="delete_pet.php?id=<?= $pet['pet_id'] ?>&owner_id=<?= $selected_owner_id ?>" onclick="return confirm('Are you sure you want to remove this pet?');" class="text-red-500 hover:underline text-sm">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</body>
</html>
