<?php

$queryBrandChart = mysqli_query($conn, "
    SELECT 
        b.brand_name AS brand,
        COUNT(*) AS total_produk
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b
        ON f.brand_id = b.brand_id
    GROUP BY b.brand_name
    ORDER BY total_produk DESC
    LIMIT 5
");

$brand_labels = [];
$brand_totals = [];

while ($row = mysqli_fetch_assoc($queryBrandChart)) {
    $brand_labels[] = $row['brand'];
    $brand_totals[] = (int) $row['total_produk'];
}

$queryPriceCategoryChart = mysqli_query($conn, "
    SELECT 
        pc.category_name AS price_category,
        COUNT(*) AS total_produk
    FROM fact_smartwatch f
    LEFT JOIN dim_price_category pc
        ON f.category_id = pc.category_id
    GROUP BY pc.category_name
    ORDER BY total_produk DESC
");

$price_category_labels = [];
$price_category_totals = [];

while ($row = mysqli_fetch_assoc($queryPriceCategoryChart)) {
    $price_category_labels[] = $row['price_category'];
    $price_category_totals[] = (int) $row['total_produk'];
}

?>