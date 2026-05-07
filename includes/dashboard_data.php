<?php

$queryTotalProduk = mysqli_query($conn, "
    SELECT COUNT(*) AS total_produk
    FROM fact_smartwatch
");
$total_produk = mysqli_fetch_assoc($queryTotalProduk)['total_produk'] ?? 0;

$queryTotalBrand = mysqli_query($conn, "
    SELECT COUNT(*) AS total_brand
    FROM dim_brand
");
$total_brand = mysqli_fetch_assoc($queryTotalBrand)['total_brand'] ?? 0;

$queryAvgPrice = mysqli_query($conn, "
    SELECT AVG(current_price) AS avg_price
    FROM fact_smartwatch
");
$avg_price = mysqli_fetch_assoc($queryAvgPrice)['avg_price'] ?? 0;

$queryAvgRating = mysqli_query($conn, "
    SELECT AVG(rating) AS avg_rating
    FROM fact_smartwatch
");
$avg_rating = mysqli_fetch_assoc($queryAvgRating)['avg_rating'] ?? 0;

?>