<?php

$queryTotalBrands = mysqli_query($conn, "
    SELECT COUNT(*) AS total_brands
    FROM dim_brand
");

$totalBrands = mysqli_fetch_assoc($queryTotalBrands)['total_brands'] ?? 0;


$queryTopBrand = mysqli_query($conn, "
    SELECT 
        b.brand_name AS brand,
        COUNT(*) AS total_produk,
        AVG(f.rating) AS avg_rating
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b
        ON f.brand_id = b.brand_id
    GROUP BY b.brand_name
    ORDER BY total_produk DESC
    LIMIT 1
");

$topBrandData = mysqli_fetch_assoc($queryTopBrand);

$topBrand = $topBrandData['brand'] ?? '-';
$productsTopBrand = $topBrandData['total_produk'] ?? 0;
$avgRatingTopBrand = isset($topBrandData['avg_rating'])
    ? number_format($topBrandData['avg_rating'], 2)
    : '0.00';


$queryBrandSummary = mysqli_query($conn, "
    SELECT 
        b.brand_name AS brand,
        COUNT(*) AS total_produk,
        AVG(f.rating) AS avg_rating,
        AVG(f.current_price) AS avg_price
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b
        ON f.brand_id = b.brand_id
    GROUP BY b.brand_name
    ORDER BY total_produk DESC
    LIMIT 10
");

?>