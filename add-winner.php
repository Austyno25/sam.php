<?php
session_start();
if (!isset($_SESSION["admin"])) {
  header("Location: login.php");
  exit;
}
include("../db.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $ticket = $_POST["ticket"];
  $name = $_POST["name"];
  $prize = $_POST["prize"];

  $stmt = $conn->prepare("INSERT INTO winners (ticket_number, name, prize) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $ticket, $name, $prize);

  if ($stmt->execute()) {
    $success = "Winner added successfully!";
  } else {
    $error = "Error: " . $conn->error;
  }

  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Winner</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
    <h1 class="text-2xl font-bold text-blue-600 mb-6 text-center">Add Winner</h1>

    <?php if(isset($success)): ?><p class="text-green-600 mb-4"><?= $success ?></p><?php endif; ?>
    <?php if(isset($error)): ?><p class="text-red-600 mb-4"><?= $error ?></p><?php endif; ?>

    <form method="POST">
      <input type="text" name="ticket" placeholder="Ticket number" required class="w-full border border-gray-300 p-3 rounded-lg mb-4">
      <input type="text" name="name" placeholder="Winner name" required class="w-full border border-gray-300 p-3 rounded-lg mb-4">
      <input type="text" name="prize" placeholder="Prize" required class="w-full border border-gray-300 p-3 rounded-lg mb-4">
      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700">Add Winner</button>
    </form>

    <a href="dashboard.php" class="block text-center text-blue-500 mt-4 hover:underline">← Back to Dashboard</a>
  </div>
</body>
</html>
