<?php
session_start();
if (!isset($_SESSION["admin"])) {
  header("Location: login.php");
  exit;
}
include("../database.php");
$result = $conn->query("SELECT * FROM winners ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
  <nav class="bg-blue-600 text-white px-6 py-4 flex justify-between">
    <h1 class="font-bold text-xl">Admin Dashboard</h1>
    <div>
      <a href="add-winner.php" class="bg-white text-blue-600 px-3 py-1 rounded mr-2">Add Winner</a>
      <a href="logout.php" class="bg-red-500 px-3 py-1 rounded">Logout</a>
    </div>
  </nav>

  <div class="container mx-auto mt-10 px-4">
    <h2 class="text-2xl font-semibold mb-4">Winner List</h2>
    <table class="w-full border-collapse bg-white shadow-md rounded-xl overflow-hidden">
      <thead class="bg-blue-100">
        <tr>
          <th class="p-3 border">Ticket</th>
          <th class="p-3 border">Name</th>
          <th class="p-3 border">Prize</th>
          <th class="p-3 border">Date</th>
          <th class="p-3 border">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr class="text-center hover:bg-gray-50">
          <td class="p-3 border"><?= $row["ticket_number"] ?></td>
          <td class="p-3 border"><?= $row["name"] ?></td>
          <td class="p-3 border"><?= $row["prize"] ?></td>
          <td class="p-3 border"><?= $row["created_at"] ?></td>
          <td class="p-3 border">
            <a href="delete-winner.php?id=<?= $row['id'] ?>" class="text-red-600 font-semibold hover:underline">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
