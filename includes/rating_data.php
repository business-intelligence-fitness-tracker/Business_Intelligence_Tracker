<?php

$queryRatingKpi = mysqli_query($conn, "
    SELECT 
        AVG(f.rating) AS avg_rating,
        MAX(f.rating) AS max_rating,
        MIN(f.rating) AS min_rating
    FROM fact_smartwatch f
");

$ratingKpi = mysqli_fetch_assoc($queryRatingKpi);

$avgRating = $ratingKpi['avg_rating'] ?? 0;
$maxRating = $ratingKpi['max_rating'] ?? 0;
$minRating = $ratingKpi['min_rating'] ?? 0;

$queryHighRatedProducts = mysqli_query($conn, "
    SELECT COUNT(*) AS high_rated_products
    FROM fact_smartwatch
    WHERE rating >= 4.0
");

$highRatedProducts = mysqli_fetch_assoc($queryHighRatedProducts)['high_rated_products'] ?? 0;

$queryTopRatedProducts = mysqli_query($conn, "
    SELECT 
        b.brand_name,
        f.model_name,
        f.current_price,
        f.rating,
        pc.category_name
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b 
        ON f.brand_id = b.brand_id
    LEFT JOIN dim_price_category pc
        ON f.category_id = pc.category_id
    ORDER BY f.rating DESC
    LIMIT 10
");

?>