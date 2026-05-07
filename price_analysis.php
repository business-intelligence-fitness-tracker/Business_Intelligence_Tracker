<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
include "includes/price_data.php";
include "includes/price_chart.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Price Analysis - Fitness Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style/price_analysis.css">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-top">
        <h4><i class="bi bi-bar-chart-line-fill"></i> BI Dashboard</h4>

        <a href="index.php">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <a href="brand_analysis.php">
            <i class="bi bi-tags-fill"></i> Brand Analysis
        </a>

        <a href="price_analysis.php" class="active">
            <i class="bi bi-cash-stack"></i> Price Analysis
        </a>

        <a href="rating_analysis.php">
            <i class="bi bi-star-fill"></i> Rating Analysis
        </a>
    </div>

    <div class="sidebar-bottom">
        <a href="logout.php" class="logout">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

<div class="main-content">

    <div class="header">
        <div>
            <h2>Price Analysis</h2>
            <p>Analisis distribusi harga dan kategori produk.</p>
        </div>

        <div class="currency-wrapper">
            <label for="currencySelect">Currency</label>
            <div class="currency-select-box">
                <i class="bi bi-currency-exchange"></i>
                <select id="currencySelect">
                    <option value="INR">INR · ₹</option>
                    <option value="IDR">IDR · Rp</option>
                    <option value="USD">USD · $</option>
                </select>
            </div>
        </div>
    </div>
    <div class="row g-4 dashboard-row">
        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>Average Price</p>
                    <h3 class="currency-kpi" data-price="<?= $avgPrice; ?>"></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>Highest Price</p>
                    <h3 class="currency-kpi" data-price="<?= $maxPrice; ?>"></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>Lowest Price</p>
                    <h3 class="currency-kpi" data-price="<?= $minPrice; ?>"></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>Premium Products</p>
                    <h3><?= number_format($premiumProducts); ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mt-1">
        <div class="col-md-12">
            <div class="card chart-card">
                <div class="chart-header">
                    <h5>Price Category Distribution</h5>
                    <p>Distribusi produk berdasarkan kategori harga.</p>
                </div>
                <div class="chart-box doughnut-main-chart">
                    <canvas id="priceCategoryChart"></canvas>
                    <div class="doughnut-center">
                        <h3><?= array_sum($priceTotals); ?></h3>
                        <p>Products</p>
                    </div>
                </div>
                <div class="chart-badge-list">
                    <span class="category-badge budget">Budget</span>
                    <span class="category-badge mid-range">Mid Range</span>
                    <span class="category-badge premium">Premium</span>
                    <span class="category-badge luxury">Luxury</span>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mt-1">
        <div class="col-md-6">
            <div class="card chart-card h-100">
                <div class="chart-header">
                    <h5>Most Expensive Brands</h5>
                    <p>Top brand berdasarkan rata-rata harga tertinggi.</p>
                </div>
                <div class="chart-box secondary-chart">
                    <canvas id="expensiveBrandChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card chart-card h-100">
                <div class="chart-header">
                    <h5>Price Range Distribution</h5>
                    <p>Distribusi produk berdasarkan rentang harga.</p>
                </div>
                <div class="chart-box secondary-chart">
                    <canvas id="priceRangeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mt-1">
        <div class="col-md-12">
            <div class="card table-card">
                <div class="table-header">
                    <div>
                        <h5>Price Summary by Brand</h5>
                        <p>Ringkasan harga rata-rata, tertinggi, dan terendah tiap brand.</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table product-table">
                        <thead>
                            <tr>
                                <th>Brand</th>
                                <th>Total Products</th>
                                <th>Average Price</th>
                                <th>Highest Price</th>
                                <th>Lowest Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($queryPriceSummary)) { ?>
                            <tr>
                                <td><?= htmlspecialchars($row['brand']); ?></td>
                                <td><?= number_format($row['total_produk']); ?></td>
                                <td class="price-cell" data-price="<?= $row['avg_price']; ?>"></td>
                                <td class="price-cell" data-price="<?= $row['max_price']; ?>"></td>
                                <td class="price-cell" data-price="<?= $row['min_price']; ?>"></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const priceCategoryLabels = <?= json_encode($priceLabels); ?>;
const priceCategoryTotals = <?= json_encode($priceTotals); ?>;

new Chart(document.getElementById('priceCategoryChart'), {
    type: 'doughnut',
    data: {
        labels: priceCategoryLabels,
        datasets: [{
            data: priceCategoryTotals,
            backgroundColor: [
                '#8ccdf8',
                '#b8aaf7',
                '#79ffaa',
                '#f1da81'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: '#111827',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                padding: 12
            }
        }
    }
});
</script>

<script>
const expensiveBrandLabels = <?= json_encode($expensiveBrandLabels); ?>;
const expensiveBrandPricesINR = <?= json_encode($expensiveBrandValues); ?>;

let expensiveBrandChart = new Chart(document.getElementById('expensiveBrandChart'), {
    type: 'bar',
    data: {
        labels: expensiveBrandLabels,
        datasets: [{
            data: expensiveBrandPricesINR,
            backgroundColor: '#5977b9',
            borderRadius: 10,
            borderSkipped: false
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: '#111827',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                padding: 12
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                grid: {
                    color: '#eef2f7'
                },
                ticks: {
                    color: '#6b7280'
                }
            },
            y: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#6b7280'
                }
            }
        }
    }
});
</script>

<script>
const priceRangeLabels = <?= json_encode($priceRangeLabels); ?>;
const priceRangeTotals = <?= json_encode($priceRangeTotals); ?>;

new Chart(document.getElementById('priceRangeChart'), {
    type: 'bar',
    data: {
        labels: priceRangeLabels,
        datasets: [{
            data: priceRangeTotals,
            backgroundColor: [
                '#c7d2fe',
                '#a8a5db',
                '#8b9fe0',
                '#97addc',
                '#5977b9'
            ],
            borderRadius: 10,
            borderSkipped: false,
            barThickness: 42
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: '#111827',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                padding: 12
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#6b7280'
                }
            },
            y: {
                beginAtZero: true,
                grid: {
                    color: '#eef2f7'
                },
                ticks: {
                    color: '#6b7280',
                    precision: 0
                }
            }
        }
    }
});
</script>

<script>
const rates = {
    INR: 1,
    IDR: 190,
    USD: 0.012
};

function formatCurrency(value, currency) {
    if (currency === 'IDR') {
        return 'Rp ' + (value / 1000000).toFixed(2) + ' jt';
    }
    if (currency === 'USD') {
        return '$ ' + value.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    return '₹ ' + Math.round(value).toLocaleString('en-IN');
}

function updateCurrency() {

    const selected = document.getElementById('currencySelect').value;
    const rate = rates[selected];
    document.querySelectorAll('.currency-kpi').forEach(item => {
        const base = parseFloat(item.dataset.price);
        item.innerText = formatCurrency(base * rate, selected);
    });

    document.querySelectorAll('.price-cell').forEach(cell => {
        const base = parseFloat(cell.dataset.price);
        cell.innerText = formatCurrency(base * rate, selected);
    });
    document.querySelectorAll('th')[2].innerText =
        'Average Price (' + selected + ')';
    document.querySelectorAll('th')[3].innerText =
        'Highest Price (' + selected + ')';
    document.querySelectorAll('th')[4].innerText =
        'Lowest Price (' + selected + ')';
    expensiveBrandChart.data.datasets[0].data =
        expensiveBrandPricesINR.map(value => value * rate);

    expensiveBrandChart.update();
}

document.getElementById('currencySelect')
    .addEventListener('change', updateCurrency);

updateCurrency();
</script>

</body>
</html>