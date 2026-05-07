<?php
$queryChartBrand = mysqli_query($conn, "
    SELECT 
        b.brand_name AS brand,
        COUNT(*) AS total_produk
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b
        ON f.brand_id = b.brand_id
    GROUP BY b.brand_name
    ORDER BY total_produk DESC
    LIMIT 10
");

$brandLabels = [];
$brandTotals = [];

while ($row = mysqli_fetch_assoc($queryChartBrand)) {
    $brandLabels[] = $row['brand'];
    $brandTotals[] = (int) $row['total_produk'];
}

$queryBrandRating = mysqli_query($conn, "
    SELECT 
        b.brand_name AS brand,
        AVG(f.rating) AS avg_rating
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b
        ON f.brand_id = b.brand_id
    GROUP BY b.brand_name
    ORDER BY avg_rating DESC
    LIMIT 5
");

$brandRatingLabels = [];
$brandRatingValues = [];

while ($row = mysqli_fetch_assoc($queryBrandRating)) {
    $brandRatingLabels[] = $row['brand'];
    $brandRatingValues[] = round($row['avg_rating'], 2);
}

$queryBrandPrice = mysqli_query($conn, "
    SELECT 
        b.brand_name AS brand,
        AVG(f.current_price) AS avg_price
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b
        ON f.brand_id = b.brand_id
    GROUP BY b.brand_name
    ORDER BY avg_price DESC
    LIMIT 5
");

$brandPriceLabels = [];
$brandPriceValues = [];

while ($row = mysqli_fetch_assoc($queryBrandPrice)) {
    $brandPriceLabels[] = $row['brand'];
    $brandPriceValues[] = round($row['avg_price'], 0);
}

?>