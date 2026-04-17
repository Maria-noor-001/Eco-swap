<?php
// Return clear message on wrong request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Use POST to submit orders.';
    exit;
}

// Database connection
$host = "localhost";
$db = "eco_swap";
$user = "root";
$pass = "";

// Try to use mysqli if the extension/class is available; otherwise fall back to file storage
$use_file_fallback = false;

$conn = null;
if (class_exists('mysqli') && extension_loaded('mysqli')) {
    $conn = @new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error ?? false) {
        $use_file_fallback = true;
    }
} else {
    $use_file_fallback = true;
}

// Get form data safely
$name     = $_POST['name'] ?? '';
$email    = $_POST['email'] ?? '';
$phone    = $_POST['phone'] ?? '';
$category = $_POST['category'] ?? '';
$quantity = $_POST['quantity'] ?? 0;

// SQL query (table name = orders ✅)
if ($use_file_fallback) {
    $ordersFile = __DIR__ . '/orders.json';
    $orders = [];
    if (file_exists($ordersFile)) {
        $contents = file_get_contents($ordersFile);
        $orders = $contents ? json_decode($contents, true) : [];
        if (!is_array($orders)) $orders = [];
    }

    $orders[] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'category' => $category,
        'quantity' => (int)$quantity,
        'created' => time()
    ];

    file_put_contents($ordersFile, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
    header("Location: ../thankyou.html");
    exit();
} else {
    $sql = "INSERT INTO orders (name, email, phone, category, quantity) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        echo "<h2 style='color:red; text-align:center;'>Server Error</h2>";
        $conn->close();
        exit();
    }
    $stmt->bind_param("ssssi", $name, $email, $phone, $category, $quantity);
    if ($stmt->execute()) {
        header("Location: ../thankyou.html");
        exit();
    } else {
        echo "<h2 style='color:red; text-align:center;'>Order Failed</h2>";
    }
    $stmt->close();
    $conn->close();
}
?>