
<?php

require_once 'includes/functions.php';

$expenses = getExpenses();

$totalExpenses = 0;
$monthlyExpenses = 0;

$currentMonth = date('Y-m');


$monthlyChartData = [];

for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));

    $monthlyChartData[$month] = 0;
}

foreach ($expenses as $expense) {
    $expenseMonth = substr($expense['date'], 0, 7);

    if (isset($monthlyChartData[$expenseMonth])) {
        $monthlyChartData[$expenseMonth] += (float)$expense['amount'];
    }
}


foreach ($expenses as $expense) {

    $amount = (float) $expense['amount'];

    $totalExpenses += $amount;

    if (substr($expense['date'], 0, 7) === $currentMonth) {
        $monthlyExpenses += $amount;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Expense Tracker</title>

    <link rel="stylesheet"
          href="assets/css/style.css">

</head>

<body>



<div class="app-layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">E</div>
            <div>
                <h2>ExpenseFlow</h2>
                <span>PERSONAL FINANCE</span>
            </div>
        </div>

        <nav class="sidebar-nav">

            <p class="nav-label">MENU</p>

            <a href="#dashboard" class="nav-link active">
                <span>⌂</span>
                Dashboard
            </a>

            <a href="#transactions" class="nav-link">
                <span>↔</span>
                Transactions
            </a>

            <a href="#analytics" class="nav-link">
                <span>▥</span>
                Analytics
            </a>

        </nav>

        <div class="sidebar-footer">
            <p>Manage your money smarter.</p>
            <span>ExpenseFlow © 2026</span>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="main-content" id="dashboard">

        <div class="container">


        <header>
            <h1>Expense Tracker</h1>
            <p>Manage your daily expenses easily.</p>
            <button type="button" id="themeToggle" class="theme-toggle">
    🌙 Dark Mode
</button>
        </header>

        <!-- Summary Cards -->

        <section class="summary">

            <div class="card">
                <h3>Total Expenses</h3>

                <h2>
                    Rs. <?php echo number_format($totalExpenses, 2); ?>
                </h2>
            </div>

            <div class="card">
                <h3>This Month</h3>

                <h2>
                    Rs. <?php echo number_format($monthlyExpenses, 2); ?>
                </h2>
            </div>



            <div class="card">
                <h3>Total Transactions</h3>

                <h2>
                    <?php echo count($expenses); ?>
                </h2>
            </div>

        </section>

        <section class="chart-section" id="analytics">

                <h2>Monthly Expenses</h2>

                <div class="chart-container">
                    <canvas
                        id="expenseChart"
                        data-labels="<?php echo htmlspecialchars(json_encode(array_map(
                            fn($month) => date('M Y', strtotime($month . '-01')),
                            array_keys($monthlyChartData)
                        )), ENT_QUOTES, 'UTF-8'); ?>"
                        data-values="<?php echo htmlspecialchars(json_encode(array_values($monthlyChartData)), ENT_QUOTES, 'UTF-8'); ?>"
                    ></canvas>
                </div>

                </section>

        <section class="add-expense">
    <h2>Add New Expense</h2>

    <form action="add_expense.php" method="POST">

        <div class="form-group">
            <label for="title">Expense Title</label>
            <input
                type="text"
                id="title"
                name="title"
                placeholder="e.g. Lunch"
                required
            >
        </div>

        <div class="form-group">
            <label for="amount">Amount (Rs.)</label>
            <input
                type="number"
                id="amount"
                name="amount"
                placeholder="e.g. 1500"
                min="0.01"
                step="0.01"
                required
            >
        </div>

        <div class="form-group">
            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="">Select Category</option>
                <option value="Food">Food</option>
                <option value="Transport">Transport</option>
                <option value="Shopping">Shopping</option>
                <option value="Bills">Bills</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label for="date">Date</label>
            <input
                type="date"
                id="date"
                name="date"
                required
            >
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                placeholder="Add a short description..."
                rows="3"
            ></textarea>
        </div>

        <button type="submit">Save Expense</button>

    </form>
</section>


        <!-- Recent Expenses -->

        <section class="transactions" id="transactions">

            <h2>Recent Expenses</h2>


            <div class="filter-controls">

            <input
                type="text"
                id="searchExpense"
                placeholder="Search expenses..."
            >

            <select id="categoryFilter">
                <option value="all">All Categories</option>
                <option value="Food">Food</option>
                <option value="Transport">Transport</option>
                <option value="Shopping">Shopping</option>
                <option value="Bills">Bills</option>
                <option value="Other">Other</option>
            </select>

            </div>


            <?php if (empty($expenses)): ?>

                <p>No expenses added yet.</p>

            <?php else: ?>

                <?php foreach (array_reverse($expenses) as $expense): ?>

                    
            <div
                class="expense-item"
                data-title="<?php echo htmlspecialchars(strtolower($expense['title']), ENT_QUOTES, 'UTF-8'); ?>"
                data-category="<?php echo htmlspecialchars($expense['category'], ENT_QUOTES, 'UTF-8'); ?>"
            >


                        <div>
                            <strong>
                                <?php echo htmlspecialchars($expense['title']); ?>
                            </strong>

                            <p>
                                <?php echo htmlspecialchars($expense['category']); ?>
                                |
                                <?php echo htmlspecialchars($expense['date']); ?>
                            </p>
                        </div>

                        
                        <div class="expense-actions">

                        <strong>
                            Rs. <?php echo number_format((float)$expense['amount'], 2); ?>
                        </strong>

                        <a
                            href="update_expense.php?id=<?php echo urlencode($expense['id']); ?>"
                            class="edit-btn"
                        >
                            Edit
                        </a>

                            <form action="delete_expense.php" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this expense?');">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?php echo htmlspecialchars($expense['id']); ?>"
                                >

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>

                            </form>


                        </div>


                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </div>
    </div>
    </main>

</div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/script.js"></script>

</body>

</html>
