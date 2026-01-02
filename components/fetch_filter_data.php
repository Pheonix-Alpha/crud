<?php
// Categories
$categories = [];
$res = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category ASC");
while ($row = mysqli_fetch_assoc($res)) if ($row['category']) $categories[] = $row['category'];

// Brands
$brands = [];
$res = mysqli_query($conn, "SELECT DISTINCT brand FROM products ORDER BY brand ASC");
while ($row = mysqli_fetch_assoc($res)) if ($row['brand']) $brands[] = $row['brand'];

// Sizes
$sizes = [];
$res = mysqli_query($conn, "SELECT DISTINCT size FROM products ORDER BY size ASC");
while ($row = mysqli_fetch_assoc($res)) if ($row['size']) $sizes[] = $row['size'];

// Price Range
$q = mysqli_query($conn, "SELECT MIN(price) AS minP, MAX(price) AS maxP FROM products");
$row = mysqli_fetch_assoc($q);
$minPrice = $row['minP'];
$maxPrice = $row['maxP'];
?>
