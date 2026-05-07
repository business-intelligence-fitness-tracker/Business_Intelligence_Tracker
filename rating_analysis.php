<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
include "includes/rating_data.php";
include "includes/rating_chart.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rating Analysis - Fitness Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="style/rating_analysis.css">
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

        <a href="price_analysis.php">
            <i class="bi bi-cash-stack"></i> Price Analysis
        </a>

        <a href="rating_analysis.php" class="active">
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
            <h2>Rating Analysis</h2>
            <p>Analisis kualitas produk berdasarkan rating dan performa brand.</p>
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
                    <p>Average Rating</p>
                    <h3><?= number_format($avgRating, 2); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>Highest Rating</p>
                    <h3><?= number_format($maxRating, 2); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>Lowest Rating</p>
                    <h3><?= number_format($minRating, 2); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card">
                <div>
                    <p>High Rated Products</p>
                    <h3><?= number_format($highRatedProducts); ?></h3>
                </div>
            </div>
        </div>

    </div>
    <div class="row g-4 mt-1">
        <div class="col-md-12">

            <div class="card chart-card">
                <div class="chart-header">
                    <h5>Rating Distribution</h5>
                    <p>Distribusi produk berdasarkan kelompok rating.</p>
                </div>

                <div class="chart-box rating-main-chart">
                    <canvas id="ratingDistributionChart"></canvas>
                </div>
            </div>

        </div>
    </div>
    <div class="row g-4 mt-1">
        <div class="col-md-12">

            <div class="card chart-card">
                <div class="chart-header">
                    <h5>Top Rated Brands</h5>
                    <p>Brand dengan rata-rata rating tertinggi.</p>
                </div>

                <div class="chart-box secondary-chart">
                    <canvas id="topRatedBrandChart"></canvas>
                </div>
            </div>

        </div>
    </div>
    <div class="row g-4 mt-1">
        <div class="col-md-12">

            <div class="card table-card">
                <div class="table-header">
                    <div>
                        <h5>Top Rated Products</h5>
                        <p>Daftar produk dengan rating tertinggi.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table product-table">
                        <thead>
                            <tr>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Price</th>
                                <th>Rating</th>
                                <th>Price Category</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($queryTopRatedProducts)) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['brand_name']); ?></td>
                                    <td><?= htmlspecialchars($row['model_name']); ?></td>
                                    <td class="price-cell" data-price="<?= $row['current_price']; ?>"></td>
                                    <td><?= number_format($row['rating'], 2); ?></td>
                                    <td>
                                        <span class="category-badge <?= strtolower(str_replace(' ', '-', $row['category_name'])); ?>">
                                            <?= htmlspecialchars($row['category_name']); ?>
                                        </span>
                                    </td>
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
const ratingDistributionLabels = <?= json_encode($ratingDistributionLabels); ?>;
const ratingDistributionTotals = <?= json_encode($ratingDistributionTotals); ?>;

new Chart(document.getElementById('ratingDistributionChart'), {
    type: 'bar',
    data: {
        labels: ratingDistributionLabels,
        datasets: [{
            data: ratingDistributionTotals,
            backgroundColor: [
                '#5977b9',
                '#7f96cf',
                '#97addc',
                '#c7d2fe'
            ],
            borderRadius: 10,
            borderSkipped: false,
            barThickness: 46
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
const topRatedBrandLabels = <?= json_encode($topRatedBrandLabels); ?>;
const topRatedBrandValues = <?= json_encode($topRatedBrandValues); ?>;

new Chart(document.getElementById('topRatedBrandChart'), {
    type: 'bar',
    data: {
        labels: topRatedBrandLabels,
        datasets: [{
            data: topRatedBrandValues,
            backgroundColor: '#7f96cf',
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

    document.querySelectorAll('th')[2].innerText = 'Price (' + selected + ')';
}

document.getElementById('currencySelect').addEventListener('change', updateCurrency);
updateCurrency();
</script>

</body>
</html>