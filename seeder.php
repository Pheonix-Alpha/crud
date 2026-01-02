<?php
include "../crud/config.php"; // Your DB connection

// --- STEP 1: Create Users Table ---
$createUsersTable = "
CREATE TABLE IF NOT EXISTS users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT(11) NOT NULL DEFAULT 2,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
";

if ($conn->query($createUsersTable) === TRUE) {
    echo "Users table created or already exists.<br>";
} else {
    die("Error creating users table: " . $conn->error);
}

// --- STEP 2: Seed Default Users ---
$defaultUsers = [
    ["name" => "Admin User", "email" => "admin@gmail.com", "password" => password_hash("admin123", PASSWORD_BCRYPT), "role_id" => 1],
    ["name" => "Demo User", "email" => "demo@gmail.com", "password" => password_hash("demo123", PASSWORD_BCRYPT), "role_id" => 2],
];

$stmtUser = $conn->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");

foreach ($defaultUsers as $u) {
    $stmtUser->bind_param("sssi", $u['name'], $u['email'], $u['password'], $u['role_id']);
    if ($stmtUser->execute()) {
        echo "Inserted user: {$u['name']}<br>";
    } else {
        echo "Error inserting user {$u['name']}: " . $stmtUser->error . "<br>";
    }
}

$stmtUser->close();

// --- STEP 3: Create Products Table ---
$createProductsTable = "
CREATE TABLE IF NOT EXISTS products (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    size VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
";

if ($conn->query($createProductsTable) === TRUE) {
    echo "Products table created or already exists.<br>";
} else {
    die("Error creating products table: " . $conn->error);
}
// --- STEP 4: Seed Products ---
include "../crud/products.php"; // Your $products array
// --- Define mapping for categories, brands, sizes based on product name keywords ---
$categoryMap = [
    "Dress" => "Dresses",
    "Top"   => "Tops",
    "Skirt" => "Skirts",
    "Jacket"=> "Jackets",
    "Blouse"=> "Blouses",
    "Jeans" => "Jeans",
    "Co-ord"=> "Co-ord Sets",
    "Pajama"=> "Loungewear",
    "Tunic" => "Tops",
    "Gown"  => "Evening Gowns"
];

$brandMap = [
    "Berry"      => "Zara",
    "Checked"    => "H&M",
    "Chemise"    => "Levi's",
    "Cold-Shoulder" => "Mango",
    "Crop"       => "Puma",
    "Embroidered"=> "Nike",
    "Emerald"    => "Adidas",
    "Ethereal"   => "Zara",
    "Floral"     => "H&M",
    "Gold"       => "Gucci",
    "Kaftan"     => "Uniqlo",
    "Lace"       => "Forever21",
    "Long-Sleeved"=> "Nike",
    "Loungewear" => "Puma",
    "Midnight"   => "Adidas",
    "Mustard"    => "Zara",
    "Oversized"  => "H&M",
    "Palm"       => "Uniqlo",
    "Red"        => "Gucci",
    "Sailor"     => "Levi's",
    "Sleeveless" => "Forever21",
    "Smocked"    => "Mango",
    "Studded"    => "H&M",
    "White"      => "Zara",
    "Brown"      => "Levi's",
    "Pink"       => "Forever21",
    "Wrap"       => "Uniqlo"
];

$sizeMap = [
    "Dress"  => "M",
    "Top"    => "S",
    "Skirt"  => "M",
    "Jacket" => "L",
    "Blouse" => "S",
    "Jeans"  => "M",
    "Co-ord" => "M",
    "Pajama" => "L",
    "Tunic"  => "M",
    "Gown"   => "L"
];

// Prepare the statement
$stmtProd = $conn->prepare("INSERT INTO products (name, price, image, category, brand, size) VALUES (?, ?, ?, ?, ?, ?)");

foreach ($products as $p) {
    $name  = $p['name'];
    $price = $p['price'];
    $image = $p['image'];

    // Determine category based on product name
    $category = "Others"; // default
    foreach ($categoryMap as $keyword => $cat) {
        if (stripos($name, $keyword) !== false) {
            $category = $cat;
            break;
        }
    }

    // Determine brand based on product name
    $brand = "Generic"; // default
    foreach ($brandMap as $keyword => $b) {
        if (stripos($name, $keyword) !== false) {
            $brand = $b;
            break;
        }
    }

    // Determine size based on product name
    $size = "One Size"; // default
    foreach ($sizeMap as $keyword => $s) {
        if (stripos($name, $keyword) !== false) {
            $size = $s;
            break;
        }
    }

    $stmtProd->bind_param("sdssss", $name, $price, $image, $category, $brand, $size);

    if ($stmtProd->execute()) {
        echo "Inserted product: $name (Category: $category, Brand: $brand, Size: $size)<br>";
    } else {
        echo "Error inserting product $name: " . $stmtProd->error . "<br>";
    }
}

$stmtProd->close();


// --- STEP 5: Create Cart Table ---
$createCartTable = "
CREATE TABLE IF NOT EXISTS cart (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) UNSIGNED NOT NULL,
    product_id INT(11) UNSIGNED NOT NULL,
    qty INT(11) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
";


if ($conn->query($createCartTable) === TRUE) {
    echo "Cart table created or already exists.<br>";
} else {
    die("Error creating cart table: " . $conn->error);
}

// --- STEP 6: Seed Demo Cart Items ---
// Example: Add some products to the demo user (user_id = 2)
$demoCartItems = [
    ["user_id" => 2, "product_id" => 1, "qty" => 2],
    ["user_id" => 2, "product_id" => 3, "qty" => 1],
    ["user_id" => 2, "product_id" => 5, "qty" => 1],
];

$stmtCart = $conn->prepare("INSERT INTO cart (user_id, product_id, qty) VALUES (?, ?, ?)");

foreach ($demoCartItems as $item) {
    $stmtCart->bind_param("iii", $item['user_id'], $item['product_id'], $item['qty']);
    if ($stmtCart->execute()) {
        echo "Inserted cart item: user {$item['user_id']}, product {$item['product_id']}<br>";
    } else {
        echo "Error inserting cart item: " . $stmtCart->error . "<br>";
    }
}

$stmtCart->close();

// --- STEP 7: Create Community Table ---
$createCommunityTable = "
CREATE TABLE IF NOT EXISTS community (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
";

if ($conn->query($createCommunityTable) === TRUE) {
    echo "Community table created or already exists.<br>";
} else {
    die("Error creating community table: " . $conn->error);
}

// --- STEP 8: Seed Demo Community Emails ---
$demoCommunityEmails = [
    "subscriber1@gmail.com",
    "subscriber2@gmail.com",
    "subscriber3@gmail.com"
];

$stmtCommunity = $conn->prepare("INSERT INTO community (email) VALUES (?)");

foreach ($demoCommunityEmails as $email) {
    $stmtCommunity->bind_param("s", $email);
    if ($stmtCommunity->execute()) {
        echo "Inserted community email: $email<br>";
    } else {
        echo "Error inserting $email: " . $stmtCommunity->error . "<br>";
    }
}

$stmtCommunity->close();


// --- STEP 10: Create Orders Table ---
$createOrdersTable = "
CREATE TABLE IF NOT EXISTS orders (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) UNSIGNED NOT NULL,
    product_id INT(11) UNSIGNED NOT NULL,
    qty INT(11) NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
";

if ($conn->query($createOrdersTable) === TRUE) {
    echo "Orders table created or already exists.<br>";
} else {
    die("Error creating orders table: " . $conn->error);
}

// --- STEP 11: Seed Demo Orders ---
$demoOrders = [
    ["user_id" => 2, "product_id" => 1, "qty" => 2, "price" => 499.99],
    ["user_id" => 2, "product_id" => 3, "qty" => 1, "price" => 299.50],
    ["user_id" => 2, "product_id" => 5, "qty" => 1, "price" => 999.99]
];

$stmtOrder = $conn->prepare("INSERT INTO orders (user_id, product_id, qty, price) VALUES (?, ?, ?, ?)");

foreach ($demoOrders as $order) {
    $user_id = $order['user_id'];
    $pid = $order['product_id'];
    $qty = $order['qty'];
    $price = $order['price'];

    $stmtOrder->bind_param("iiid", $user_id, $pid, $qty, $price);
    if ($stmtOrder->execute()) {
        echo "Inserted order for user $user_id, product $pid<br>";
    } else {
        echo "Error inserting order: " . $stmtOrder->error . "<br>";
    }
}

$stmtOrder->close();


$conn->close();

echo "<br>Seeding complete!";
?>
