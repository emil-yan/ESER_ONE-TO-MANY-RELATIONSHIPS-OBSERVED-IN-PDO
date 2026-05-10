<?php 
require_once 'includes/db_connect.php'; 

// 1. Handle Form Submission (Create Owner)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_owner'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO owners (first_name, last_name, email, phone_number) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$first_name, $last_name, $email, $phone]);
    
    // Redirect to avoid form resubmission on refresh
    header("Location: index.php?success=1");
    exit;
}

// 2. Fetch all registered owners to display (Read Owners)
$owners_stmt = $pdo->query("SELECT * FROM owners ORDER BY owner_id DESC");
$registered_owners = $owners_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Clinic - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto space-y-8">
        
        <?php if(isset($_GET['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded text-center">
                Owner Registered Successfully!
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="bg-white rounded-xl shadow-md p-6 col-span-1 h-fit">
                <h2 class="text-xl font-bold mb-4 text-blue-600">Register New Owner</h2>
                
                <form action="index.php" method="POST" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">First Name</label>
                            <input type="text" name="first_name" required class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Last Name</label>
                            <input type="text" name="last_name" required class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input type="email" name="email" required class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                        <input type="text" name="phone" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    </div>

                    <button type="submit" name="register_owner" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition">
                        Register Owner
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 col-span-2">
                <h2 class="text-xl font-bold mb-4 text-gray-800">Registered Owners Dashboard</h2>
                <p class="text-sm text-gray-600 mb-4">Select an owner to log into their profile and manage their pets.</p>
                
                <?php if (empty($registered_owners)): ?>
                    <p class="text-gray-500 italic">No owners registered yet. Please register one on the left.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-800 text-white">
                                <tr>
                                    <th class="py-2 px-4 text-left">Owner Name</th>
                                    <th class="py-2 px-4 text-left">Email</th>
                                    <th class="py-2 px-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                <?php foreach ($registered_owners as $owner): ?>
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="py-3 px-4 font-medium"><?= htmlspecialchars($owner['first_name'] . ' ' . $owner['last_name']) ?></td>
                                        <td class="py-3 px-4"><?= htmlspecialchars($owner['email']) ?></td>
                                        <td class="py-3 px-4 text-center">
                                            <a href="manage_pets.php?owner_id=<?= $owner['owner_id'] ?>" class="bg-green-500 text-white px-4 py-1 rounded hover:bg-green-600 text-sm font-semibold transition">
                                                Manage Pets &rarr;
                                            </a>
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