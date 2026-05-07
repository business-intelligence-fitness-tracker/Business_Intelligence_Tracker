<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
include "includes/dashboard_data.php";
include "includes/chart_data.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fitness Tracker BI Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style/dashboard.css">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-top">
        <h4><i class="bi bi-bar-chart-line-fill"></i> BI Dashboard</h4>

        <a href="index.php" class="active">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <a href="brand_analysis.php">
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
            <h2>Fitness Tracker Analytics</h2>
            <p>Business Intelligence Dashboard</p>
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
        <div class="col-md-4">
            <div class="row g-4 kpi-grid">
                <div class="col-6">
                    <div class="card kpi-card">
                        <div>
                            <p>Total Products</p>
                            <h3><?= $total_produk; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card kpi-card">
                        <div>
                            <p>Total Brands</p>
                            <h3><?= $total_brand; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card kpi-card">
                        <div>
                            <p>Average Price</p>
                            <h3 id="avgPrice"></h3>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card kpi-card">
                        <div>
                            <p>Average Rating</p>
                            <h3><?= number_format($avg_rating, 2); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card chart-card h-100 main-chart">
                <div class="chart-header">
                    <h5>Top 5 Brand Products</h5>
                    <p>Brand dengan jumlah produk terbanyak.</p>
                </div>
                <div class="chart-box">
                    <canvas id="brandChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mt-1">
        <div class="col-md-8">
            <div class="card chart-card preview-card side-chart">
                <div class="table-header">
                    <div>
                        <h5>Product Data Preview</h5>
                        <p>Preview data produk.</p>
                    </div>
                </div>
                <div class="table-responsive product-preview-scroll">
                    <table class="table product-table">
                        <thead>
                            <tr>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Price</th>
                                <th>Rating</th>
                                <th>Category</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $produk = mysqli_query($conn, "
                                    SELECT 
                                        b.brand_name AS brand,
                                        f.model_name,
                                        f.current_price,
                                        f.rating,
                                        pc.category_name AS price_category
                                    FROM fact_smartwatch f
                                    LEFT JOIN dim_brand b
                                        ON f.brand_id = b.brand_id
                                    LEFT JOIN dim_price_category pc
                                        ON f.category_id = pc.category_id
                                    LIMIT 10
                                ");
                            while ($row = mysqli_fetch_assoc($produk)) {
                            ?>
                            <tr>
                                <td><?= $row['brand']; ?></td>
                                <td><?= $row['model_name']; ?></td>
                                <td class="price-cell" data-price="<?= $row['current_price']; ?>"></td>
                                <td><?= $row['rating']; ?></td>
                                <td>
                                    <span class="category-badge <?= strtolower(str_replace(' ', '-', $row['price_category'])) ?>">
                                        <?= $row['price_category']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php } ?>  
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card chart-card price-category-card">
                <div class="chart-header">
                    <h5>Price Category</h5>
                    <p>Distribusi kategori harga.</p>
                </div>
                <div class="chart-box doughnut-box">
                    <canvas id="priceCategoryChart"></canvas>
                    <div class="doughnut-center">
                        <h3><?= $total_produk; ?></h3>
                        <p>Products</p>
                    </div>
                </div>
                <div class="chart-badge-list">
                    <span class="category-badge budget">Budget</span>
                    <span class="category-badge mid-range">Mid Range</span>
                    <span class="category-badge luxury">Luxury</span>
                    <span class="category-badge premium">Premium</span>
                </div>
            </div>
        </div>
    </div>
</div>

    <script>
    const brandLabels = <?= json_encode($brand_labels); ?>;
    const brandTotals = <?= json_encode($brand_totals); ?>;

    const ctx = document.getElementById('brandChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: brandLabels,
            datasets: [{
                data: brandTotals,
                backgroundColor: [
                    '#5977b9',
                    '#97addc',
                    '#a8a5db',
                    '#c7d2fe',
                    '#dbeafe'
                ],
                borderRadius: 12,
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
                        color: '#6b7280',
                        font: {
                            size: 13
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#eef2f7'
                    },
                    ticks: {
                        color: '#6b7280',
                        stepSize: 10
                    }
                }
            }
        }
    });
    </script>

    <script>
    const priceCategoryLabels = <?= json_encode($price_category_labels); ?>;
    const priceCategoryTotals = <?= json_encode($price_category_totals); ?>;

    const priceCtx = document.getElementById('priceCategoryChart');

    new Chart(priceCtx, {
        type: 'doughnut',
        data: {
            labels: priceCategoryLabels,
            datasets: [{
                data: priceCategoryTotals,
                backgroundColor: [
                    '#8ccdf8',
                    '#b8aaf7',
                    '#f1da81',
                    '#79ffaa'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: {
                    display: false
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

    const avgPriceINR = <?= $avg_price ?>;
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

        const convertedAvg = avgPriceINR * rate;
        document.getElementById('avgPrice').innerText =
            formatCurrency(convertedAvg, selected);

        document.querySelectorAll('.price-cell').forEach(cell => {
            const base = parseFloat(cell.dataset.price);
            const converted = base * rate;
            cell.innerText = formatCurrency(converted, selected);
        });

        document.querySelectorAll('th')[2].innerText = 'Price (' + selected + ')';
    }
    document.getElementById('currencySelect').addEventListener('change', updateCurrency);
    updateCurrency();
    </script>

</body>
</html>