
<?php

require_once 'includes/functions.php';

$expenses = getExpenses();

// Handle update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $amount = $_POST['amount'] ?? '';
    $category = $_POST['category'] ?? '';
    $date = $_POST['date'] ?? '';
    $description = trim($_POST['description'] ?? '');

    $allowedCategories = [
        'Food',
        'Transport',
        'Shopping',
        'Bills',
        'Other'
    ];

    if (
        $id === '' ||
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
        die('Invalid expense details.');
    }

    $found = false;

    foreach ($expenses as &$expense) {
        if ($expense['id'] === $id) {

            $expense['title'] = $title;
            $expense['amount'] = (float)$amount;
            $expense['category'] = $category;
            $expense['date'] = $date;
            $expense['description'] = $description;

            $found = true;
            break;
        }
    }

    unset($expense);

    if (!$found) {
        die('Expense not found.');
    }

    if (saveExpenses($expenses)) {
        header('Location: index.php');
        exit;
    }

    die('Unable to update expense.');
}

// Get expense ID from URL
$id = $_GET['id'] ?? '';

$selectedExpense = null;

foreach ($expenses as $expense) {
    if ($expense['id'] === $id) {
        $selectedExpense = $expense;
        break;
    }
}

if (!$selectedExpense) {
    die('Expense not found.');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Expense</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <section class="add-expense">

        <h2>Edit Expense</h2>

        <form action="update_expense.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?php echo htmlspecialchars($selectedExpense['id']); ?>"
            >

            <div class="form-group">
                <label>Expense Title</label>
                <input
                    type="text"
                    name="title"
                    value="<?php echo htmlspecialchars($selectedExpense['title']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Amount (Rs.)</label>
                <input
                    type="number"
                    name="amount"
                    min="0.01"
                    step="0.01"
                    value="<?php echo htmlspecialchars((string)$selectedExpense['amount']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <?php
                    $categories = [
                        'Food',
                        'Transport',
                        'Shopping',
                        'Bills',
                        'Other'
                    ];

                    foreach ($categories as $category):
                    ?>
                        <option
                            value="<?php echo $category; ?>"
                            <?php echo $selectedExpense['category'] === $category ? 'selected' : ''; ?>
                        >
                            <?php echo $category; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Date</label>
                <input
                    type="date"
                    name="date"
                    value="<?php echo htmlspecialchars($selectedExpense['date']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea
                    name="description"
                    rows="3"
                ><?php echo htmlspecialchars($selectedExpense['description'] ?? ''); ?></textarea>
            </div>

            <button type="submit">Update Expense</button>

        </form>

        <p style="margin-top: 20px;">
            <a href="index.php">← Back to Dashboard</a>
        </p>

    </section>

</div>

</body>
</html>
