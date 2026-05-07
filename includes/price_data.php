<?php

$queryPriceKpi = mysqli_query($conn, "
    SELECT 
        AVG(current_price) AS avg_price,
        MAX(current_price) AS max_price,
        MIN(current_price) AS min_price
    FROM fact_smartwatch
");

$priceKpi = mysqli_fetch_assoc($queryPriceKpi);

$avgPrice = $priceKpi['avg_price'] ?? 0;
$maxPrice = $priceKpi['max_price'] ?? 0;
$minPrice = $priceKpi['min_price'] ?? 0;


$queryPremiumProducts = mysqli_query($conn, "
    SELECT COUNT(*) AS premium_products
    FROM fact_smartwatch f
    LEFT JOIN dim_price_category pc
        ON f.category_id = pc.category_id
    WHERE pc.category_name = 'Premium'
");

$premiumProducts = mysqli_fetch_assoc($queryPremiumProducts)['premium_products'] ?? 0;


$queryPriceSummary = mysqli_query($conn, "
    SELECT
        b.brand_name AS brand,
        COUNT(*) AS total_produk,
        AVG(f.current_price) AS avg_price,
        MAX(f.current_price) AS max_price,
        MIN(f.current_price) AS min_price
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b
        ON f.brand_id = b.brand_id
    GROUP BY b.brand_name
    ORDER BY avg_price DESC
    LIMIT 10
");

?>