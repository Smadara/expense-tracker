
<?php

require_once 'includes/functions.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Get form data
$title = trim($_POST['title'] ?? '');
$amount = $_POST['amount'] ?? '';
$category = $_POST['category'] ?? '';
$date = $_POST['date'] ?? '';
$description = trim($_POST['description'] ?? '');

// Allowed categories
$allowedCategories = [
    'Food',
    'Transport',
    'Shopping',
    'Bills',
    'Other'
];

// Validate form data
if (
    $title === '' ||
    !is_numeric($amount) ||
    (float)$amount <= 0 ||
    !in_array($category, $allowedCategories, true) ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ||
    !checkdate(
        (int)substr($date, 5, 2),
        (int)substr($date, 8, 2),
        (int)substr($date, 0, 4)
    )
) {
    die('Invalid expense details. Please go back and try again.');
}

// Get existing expenses
$expenses = getExpenses();

// Create new expense
$newExpense = [
    'id' => uniqid(),
    'title' => $title,
    'amount' => (float)$amount,
    'category' => $category,
    'date' => $date,
    'description' => $description
];

// Add expense to array
$expenses[] = $newExpense;

// Save to JSON file
if (saveExpenses($expenses)) {
    header('Location: index.php');
    exit;
} else {
    die('Unable to save expense. Please check file permissions.');
}

?>
