<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.3/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gradient-to-r from-purple-200 via-pink-200 to-yellow-100 min-h-screen p-10">

<div class="container mx-auto">
    <h1 class="text-4xl font-extrabold mb-8 text-center text-purple-700 drop-shadow-lg">User Registration</h1>

    <!-- Add User Button -->
    <div class="flex justify-center mb-6">
        <button onclick="openModal('createModal')" class="bg-gradient-to-r from-green-400 to-blue-500 hover:from-green-500 hover:to-blue-600 text-white px-6 py-2 rounded-xl shadow-lg transition duration-300 transform hover:-translate-y-1">Add User</button>
    </div>

    <!-- Users Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-xl shadow-lg overflow-hidden">
            <thead class="bg-gradient-to-r from-purple-500 to-pink-500 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">ID</th>
                    <th class="py-3 px-4 text-left">Name</th>
                    <th class="py-3 px-4 text-left">Email</th>
                    <th class="py-3 px-4 text-left">Phone</th>
                    <th class="py-3 px-4 text-left">Address</th>
                    <th class="py-3 px-4 text-left">Age</th>
                    <th class="py-3 px-4 text-left">Gender</th>
                    <th class="py-3 px-4 text-left">Occupation</th>
                    <th class="py-3 px-4 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $result = $conn->query("SELECT * FROM users");
            while($row = $result->fetch_assoc()){
                $rowColor = ($row['id'] % 2 == 0) ? "bg-purple-50" : "bg-white";
                echo "<tr class='$rowColor hover:bg-purple-100 transition duration-200'>";
                echo "<td class='py-2 px-4'>{$row['id']}</td>";
                echo "<td class='py-2 px-4'>{$row['name']}</td>";
                echo "<td class='py-2 px-4'>{$row['email']}</td>";
                echo "<td class='py-2 px-4'>{$row['phone']}</td>";
                echo "<td class='py-2 px-4'>{$row['address']}</td>";
                echo "<td class='py-2 px-4'>{$row['age']}</td>";
                echo "<td class='py-2 px-4'>{$row['gender']}</td>";
                echo "<td class='py-2 px-4'>{$row['occupation']}</td>";
                echo "<td class='py-2 px-4 flex gap-2'>
                        <button onclick='openEditModal(
                            {$row['id']},
                            \"{$row['name']}\",
                            \"{$row['email']}\",
                            \"{$row['phone']}\",
                            \"{$row['address']}\",
                            \"{$row['age']}\",
                            \"{$row['gender']}\",
                            \"{$row['occupation']}\"
                        )' class='bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg shadow'>Edit</button>
                        <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")' class='bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow'>Delete</a>
                      </td>";
                echo "</tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modals -->
<?php include 'create_modal.php'; ?>
<?php include 'edit_modal.php'; ?>

<script src="script.js"></script>
</body>
</html>
