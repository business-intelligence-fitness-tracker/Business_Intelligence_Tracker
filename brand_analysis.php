<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
include "includes/brand_data.php";
include "includes/brand_chart.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brand Analysis - Fitness Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style/brand_analysis.css">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-top">
        <h4><i class="bi bi-bar-chart-line-fill"></i> BI Dashboard</h4>

        <a href="index.php">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <a href="brand_analysis.php" class="active">
            <i class="bi bi-tags-fill"></i> Brand Analysis
        </a>

        <a href="price_analysis.php">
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
            <h2>Brand Analysis</h2>
            <p>Analisis performa produk berdasarkan brand.</p>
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
                    <p>Total Brands</p>
                    <h3><?= number_format($totalBrands); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>Top Brand</p>
                    <h3><?= htmlspecialchars($topBrand); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>Top Brand Products</p>
                    <h3><?= number_format($productsTopBrand); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>Avg Rating Top Brand</p>
                    <h3><?= $avgRatingTopBrand; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-md-12">
            <div class="card chart-card">
                <div class="chart-header">
                    <h5>Top 10 Brand Products</h5>
                    <p>Brand dengan jumlah produk terbanyak dalam dataset.</p>
                </div>

                <div class="chart-box main-brand-chart">
                    <canvas id="brandChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-md-6">
            <div class="card chart-card small-brand-chart h-100">
                <div class="chart-header">
                    <h5>Average Rating by Brand</h5>
                    <p>Top 5 brand berdasarkan rating rata-rata tertinggi.</p>
                </div>

                <div class="chart-box">
                    <canvas id="brandRatingChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card chart-card small-brand-chart h-100">
                <div class="chart-header">
                    <h5>Average Price by Brand</h5>
                    <p>Top 5 brand berdasarkan harga rata-rata tertinggi.</p>
                </div>

                <div class="chart-box">
                    <canvas id="brandPriceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-md-12">
            <div class="card table-card">
                <div class="table-header">
                    <div>
                        <h5>Brand Summary</h5>
                        <p>Ringkasan performa 10 brand teratas berdasarkan jumlah produk.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table product-table">
                        <thead>
                            <tr>
                                <th>Brand</th>
                                <th>Total Products</th>
                                <th>Average Rating</th>
                                <th>Average Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($queryBrandSummary)) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['brand']); ?></td>
                                    <td><?= number_format($row['total_produk']); ?></td>
                                    <td><?= number_format($row['avg_rating'], 2); ?></td>
                                    <td class="price-cell" data-price="<?= $row['avg_price']; ?>"></td>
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
const brandLabels = <?= json_encode($brandLabels); ?>;
const brandTotals = <?= json_encode($brandTotals); ?>;

new Chart(document.getElementById('brandChart'), {
    type: 'bar',
    data: {
        labels: brandLabels,
        datasets: [{
            data: brandTotals,
            backgroundColor: '#5977b9',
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
const brandRatingLabels = <?= json_encode($brandRatingLabels); ?>;
const brandRatingValues = <?= json_encode($brandRatingValues); ?>;

new Chart(document.getElementById('brandRatingChart'), {
    type: 'bar',
    data: {
        labels: brandRatingLabels,
        datasets: [{
            data: brandRatingValues,
            backgroundColor: '#97addc',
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
                max: 5,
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
const brandPriceLabels = <?= json_encode($brandPriceLabels); ?>;
const brandPriceValuesINR = <?= json_encode($brandPriceValues); ?>;

let brandPriceChart = new Chart(document.getElementById('brandPriceChart'), {
    type: 'bar',
    data: {
        labels: brandPriceLabels,
        datasets: [{
            data: brandPriceValuesINR,
            backgroundColor: '#a8a5db',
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

    document.querySelectorAll('.price-cell').forEach(cell => {
        const base = parseFloat(cell.dataset.price);
        cell.innerText = formatCurrency(base * rate, selected);
    });

    document.querySelectorAll('th')[3].innerText = 'Average Price (' + selected + ')';

    brandPriceChart.data.datasets[0].data = brandPriceValuesINR.map(value => value * rate);
    brandPriceChart.update();
}

document.getElementById('currencySelect').addEventListener('change', updateCurrency);
updateCurrency();
</script>

</body>
</html>