<?php

$queryRatingDistribution = mysqli_query($conn, "
    SELECT 
        CASE
            WHEN rating >= 4.5 THEN 'Excellent'
            WHEN rating >= 4.0 THEN 'Good'
            WHEN rating >= 3.5 THEN 'Average'
            ELSE 'Low'
        END AS rating_group,
        COUNT(*) AS total_produk
    FROM fact_smartwatch
    GROUP BY rating_group
    ORDER BY 
        CASE rating_group
            WHEN 'Excellent' THEN 1
            WHEN 'Good' THEN 2
            WHEN 'Average' THEN 3
            WHEN 'Low' THEN 4
        END
");

$ratingDistributionLabels = [];
$ratingDistributionTotals = [];

while ($row = mysqli_fetch_assoc($queryRatingDistribution)) {
    $ratingDistributionLabels[] = $row['rating_group'];
    $ratingDistributionTotals[] = (int) $row['total_produk'];
}

$queryTopRatedBrands = mysqli_query($conn, "
    SELECT 
        b.brand_name,
        AVG(f.rating) AS avg_rating
    FROM fact_smartwatch f
    LEFT JOIN dim_brand b
        ON f.brand_id = b.brand_id
    GROUP BY b.brand_name
    ORDER BY avg_rating DESC
    LIMIT 5
");

$topRatedBrandLabels = [];
$topRatedBrandValues = [];

while ($row = mysqli_fetch_assoc($queryTopRatedBrands)) {
    $topRatedBrandLabels[] = $row['brand_name'];
    $topRatedBrandValues[] = round($row['avg_rating'], 2);
}

?>