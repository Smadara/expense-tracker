
<?php

// Read expenses from JSON file
function getExpenses() {

    $file = __DIR__ . '/../data/expenses.json';

    if (!file_exists($file)) {
        return [];
    }

    $data = file_get_contents($file);

    $expenses = json_decode($data, true);

    return is_array($expenses) ? $expenses : [];
}

// Save expenses to JSON file
function saveExpenses($expenses) {

    $file = __DIR__ . '/../data/expenses.json';

    $json = json_encode(
        $expenses,
        JSON_PRETTY_PRINT
    );

    return file_put_contents(
        $file,
        $json,
        LOCK_EX
    ) !== false;
}

?>
