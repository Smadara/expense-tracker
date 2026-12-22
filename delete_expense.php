
<?php

require_once 'includes/functions.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'] ?? '';

if ($id === '') {
    header('Location: index.php');
    exit;
}

// Get existing expenses
$expenses = getExpenses();

// Remove selected expense
$updatedExpenses = [];

foreach ($expenses as $expense) {
    if ($expense['id'] !== $id) {
        $updatedExpenses[] = $expense;
    }
}

// Save updated expenses
if (count($updatedExpenses) < count($expenses)) {
    saveExpenses($updatedExpenses);
}

header('Location: index.php');
exit;

?>
