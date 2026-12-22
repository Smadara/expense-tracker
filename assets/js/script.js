
// Expense Search and Category Filter

const searchInput = document.getElementById('searchExpense');
const categoryFilter = document.getElementById('categoryFilter');

function filterExpenses() {

    const searchValue = searchInput.value.toLowerCase().trim();
    const selectedCategory = categoryFilter.value;

    const expenseItems = document.querySelectorAll('.expense-item');

    expenseItems.forEach(function(item) {

        const title = item.dataset.title;
        const category = item.dataset.category;

        const matchesSearch = title.includes(searchValue);

        const matchesCategory =
            selectedCategory === 'all' ||
            category === selectedCategory;

        if (matchesSearch && matchesCategory) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }

    });
}

if (searchInput && categoryFilter) {
    searchInput.addEventListener('input', filterExpenses);
    categoryFilter.addEventListener('change', filterExpenses);
}



// Monthly Expense Chart

const chartCanvas = document.getElementById('expenseChart');

if (chartCanvas && typeof Chart !== 'undefined') {

    const labels = JSON.parse(chartCanvas.dataset.labels);
    const values = JSON.parse(chartCanvas.dataset.values);

    new Chart(chartCanvas, {
        type: 'bar',

        data: {
            labels: labels,

            datasets: [{
                label: 'Expenses (Rs.)',
                data: values,
                backgroundColor: '#7255d9',
                borderRadius: 8,
                maxBarThickness: 45
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rs. ' + value;
                        }
                    }
                }
            }
        }
    });
}


// Sidebar Active Navigation

const navLinks = document.querySelectorAll('.nav-link');

navLinks.forEach(function(link) {

    link.addEventListener('click', function() {

        navLinks.forEach(function(item) {
            item.classList.remove('active');
        });

        this.classList.add('active');

    });

});


// Dark Mode Toggle with Local Storage

const themeToggle = document.getElementById('themeToggle');

// Load saved theme
const savedTheme = localStorage.getItem('expenseTheme');

if (savedTheme === 'dark') {
    document.body.classList.add('dark-mode');
}

function updateThemeButton() {
    if (document.body.classList.contains('dark-mode')) {
        themeToggle.textContent = '☀️ Light Mode';
    } else {
        themeToggle.textContent = '🌙 Dark Mode';
    }
}

if (themeToggle) {

    updateThemeButton();

    themeToggle.addEventListener('click', function() {

        document.body.classList.toggle('dark-mode');

        const currentTheme =
            document.body.classList.contains('dark-mode')
                ? 'dark'
                : 'light';

        localStorage.setItem('expenseTheme', currentTheme);

        updateThemeButton();

    });

}