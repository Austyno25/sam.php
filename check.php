<?php
header('Content-Type: text/html; charset=utf-8');
include("database.php");

$message = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $ticket = trim($_POST["ticket"]);
  $stmt = $conn->prepare("SELECT name, prize, ticket_number, created_at FROM winners WHERE ticket_number = ?");
  $stmt->bind_param("s", $ticket);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $winner = $result->fetch_assoc();
    $message = "<div class='mt-6 p-6 bg-green-100 text-green-800 rounded-lg'>
                  <p class='text-2xl font-semibold mb-4'>🎉 Congratulations!</p>
                  <div class='space-y-2 text-left'>
                    <p><strong>Name:</strong> {$winner['name']}</p>
                    <p><strong>Ticket Number:</strong> {$winner['ticket_number']}</p>
                    <p><strong>Prize:</strong> {$winner['prize']}</p>
                    <p><strong>Win Date:</strong> {$winner['created_at']}</p>
                  </div>
                </div>";
  } else {
    $message = "<div class='mt-6 p-4 bg-red-100 text-red-800 rounded-lg'>
                  <p class='text-xl font-semibold mb-2'>😔 Sorry!</p>
                  <p>This ticket number was not found in our winner list.</p>
                </div>";
  }
  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Check Winner | Samsung Promo</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">
  <?php include("navigation.php"); ?>

  <section class="min-h-screen flex items-center justify-center px-4">
    <div class="bg-white shadow-lg rounded-2xl p-10 w-full max-w-md text-center">
      <h1 class="text-3xl font-bold mb-6 text-blue-600">Check Your Ticket</h1>
      <form method="POST">
        <input type="text" name="ticket" placeholder="Enter your ticket number" 
               class="w-full border border-gray-300 p-3 rounded-lg mb-4 focus:ring focus:ring-blue-300" required>
        <button type="submit" class="btn-primary w-full">Check Now</button>
      </form>
      <?php echo $message; ?>
    </div>
  </section>
</body>
</html>