<?php

$queryPriceCategory = mysqli_query($conn, "
    SELECT
        pc.category_name AS price_category,
        COUNT(*) AS total_produk
    FROM fact_smartwatch f
    LEFT JOIN dim_price_category pc
        ON f.category_id = pc.category_id
    GROUP BY pc.category_name
    ORDER BY total_produk DESC
");

$priceLabels = [];
$priceTotals = [];

while ($row = mysqli_fetch_assoc($queryPriceCategory)) {
    $priceLabels[] = $row['price_category'];
    $priceTotals[] = (int) $row['total_produk'];
}

$queryExpensiveBrand = mysqli_query($conn, "
    SELECT
        b.brand_name AS brand,
        AVG(f.current_price) AS avg_price
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b
        ON f.brand_id = b.brand_id
    GROUP BY b.brand_name
    ORDER BY avg_price DESC
    LIMIT 10
");

$expensiveBrandLabels = [];
$expensiveBrandValues = [];

while ($row = mysqli_fetch_assoc($queryExpensiveBrand)) {
    $expensiveBrandLabels[] = $row['brand'];
    $expensiveBrandValues[] = round($row['avg_price'], 0);
}

$queryPriceRange = mysqli_query($conn, "
    SELECT
        CASE
            WHEN current_price < 2000 THEN '< 2K'
            WHEN current_price >= 2000 AND current_price < 5000 THEN '2K - 5K'
            WHEN current_price >= 5000 AND current_price < 10000 THEN '5K - 10K'
            WHEN current_price >= 10000 AND current_price < 20000 THEN '10K - 20K'
            ELSE '> 20K'
        END AS price_range,
        COUNT(*) AS total_produk
    FROM fact_smartwatch
    GROUP BY price_range
    ORDER BY
        CASE price_range
            WHEN '< 2K' THEN 1
            WHEN '2K - 5K' THEN 2
            WHEN '5K - 10K' THEN 3
            WHEN '10K - 20K' THEN 4
            WHEN '> 20K' THEN 5
        END
");

$priceRangeLabels = [];
$priceRangeTotals = [];

while ($row = mysqli_fetch_assoc($queryPriceRange)) {
    $priceRangeLabels[] = $row['price_range'];
    $priceRangeTotals[] = (int) $row['total_produk'];
}

?>