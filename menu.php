<?php
session_start();

// Menu items grouped by category
$menu_items = [
    "Veg" => [
        ["id" => 1, "name" => "Margherita Pizza", "price" => 299, "desc" => "Classic cheese and tomato pizza.", "img" => "images/pizza.jpg"],
        ["id" => 2, "name" => "Veg Burger", "price" => 199, "desc" => "Fresh lettuce, tomato, and cheese.", "img" => "images/burger.jpg"],
        ["id" => 3, "name" => "Pasta Alfredo", "price" => 249, "desc" => "Creamy Alfredo sauce with mushrooms.", "img" => "images/pasta.jpg"],
        ["id" => 6, "name" => "Paneer Butter Masala", "price" => 229, "desc" => "Soft paneer cubes in creamy tomato gravy.", "img" => "images/paneer.jpg"],
        ["id" => 7, "name" => "Masala Dosa", "price" => 129, "desc" => "Crispy dosa stuffed with spiced potato filling.", "img" => "images/dosa.jpg"]
    ],

    "Non-Veg" => [
        ["id" => 5, "name" => "Chicken Donne Biriyani", "price" => 259, "desc" => "Served in a large dried palm leaf cup called 'donne'.", "img" => "images/donne.jpg"],
        ["id" => 11, "name" => "Hyderabadi Mutton Biryani", "price" => 349, "desc" => "Authentic slow-cooked mutton biryani with saffron.", "img" => "images/muttonbiryani.jpg"],
        ["id" => 12, "name" => "Butter Chicken", "price" => 280, "desc" => "Tender chicken in buttery tomato sauce.", "img" => "images/butter_chicken.jpg"],
        ["id" => 14, "name" => "Fish Curry", "price" => 260, "desc" => "Tangy and spicy coastal-style fish curry.", "img" => "images/fish_curry.jpg"]
    ],

    "Soft Drinks" => [
        ["id" => 21, "name" => "Masala Chai", "price" => 49, "desc" => "Spiced Indian tea brewed with ginger and cardamom.", "img" => "images/tea.jpg"],
        ["id" => 22, "name" => "Cold Coffee", "price" => 80, "desc" => "Chilled coffee with cream and ice.", "img" => "images/cold_coffee.jpg"],
        ["id" => 23, "name" => "Fresh Lime Soda", "price" => 60, "desc" => "Refreshing lime soda sweet or salty.", "img" => "images/lime_soda.jpg"]
    ],

    "Snacks & Desserts" => [
        ["id" => 4, "name" => "Chocolate Cake", "price" => 149, "desc" => "Rich and moist chocolate delight.", "img" => "images/cake.jpg"],
        ["id" => 12, "name" => "Gulab Jamun", "price" => 89, "desc" => "Soft fried dough balls soaked in sugar syrup.", "img" => "images/gulabjamun.jpg"],
        ["id" => 17, "name" => "Samosa", "price" => 50, "desc" => "Crispy pastry filled with spiced potatoes.", "img" => "images/samosa.jpg"]
    ]
];

// Add to cart logic
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $item_id = $_POST['item_id'];
    foreach ($menu_items as $category) {
        foreach ($category as $item) {
            if ($item['id'] == $item_id) {
                $_SESSION['cart'][] = $item;
                $message = $item['name'] . " added to cart!";
                break 2;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu with Tabs</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="menu.css">
<style>
    .success-msg {
        background: #4CAF50;
        color: white;
        padding: 10px;
        margin: 10px auto;
        text-align: center;
        border-radius: 5px;
        width: 50%;
    }
    /* Tab Styles */
    .tabs {
        display: flex;
        justify-content: center;
        margin: 20px 0;
        gap: 10px;
    }
    .tab-btn {
        padding: 10px 20px;
        border: none;
        background: #f44336;
        color: white;
        cursor: pointer;
        border-radius: 5px;
        font-weight: bold;
    }
    .tab-btn.active {
        background: #d32f2f;
    }
    .menu-section {
        display: none;
        animation: fadeIn 0.3s ease-in-out;
    }
    .menu-section.active {
        display: block;
    }
    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }
</style>
</head>
<body>

<header>
    <div class="logo"><h1>🍽️ The Grand Palate</h1></div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php" class="active">Menu</a></li>
            <li><a href="Gallery.php">Gallery</a></li>
            <li><a href="table_booking.php">Book Table</a></li>
            <li><a href="order.php">Order Online (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a></li>
            <li><a href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
</header>

<?php if ($message): ?>
    <div class="success-msg"><?php echo $message; ?></div>
<?php endif; ?>

<!-- Tabs -->
<div class="tabs">
    <?php foreach(array_keys($menu_items) as $index => $category_name): ?>
        <button class="tab-btn <?php echo $index === 0 ? 'active' : ''; ?>" onclick="showTab('<?php echo $category_name; ?>')">
            <?php echo $category_name; ?>
        </button>
    <?php endforeach; ?>
</div>

<!-- Menu Sections -->
<section class="menu-container">
    <?php foreach($menu_items as $category_name => $items): ?>
        <div class="menu-section <?php echo $category_name === array_keys($menu_items)[0] ? 'active' : ''; ?>" id="<?php echo $category_name; ?>">
            <div class="menu-grid">
                <?php foreach($items as $item): ?>
                    <div class="menu-card">
                        <img src="<?php echo $item['img']; ?>" alt="<?php echo $item['name']; ?>">
                        <h3><?php echo $item['name']; ?></h3>
                        <p><?php echo $item['desc']; ?></p>
                        <span class="price">₹<?php echo $item['price']; ?></span>
                        <form method="post">
                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?> The Grand Palate. All rights reserved.</p>
</footer>

<script>
function showTab(tabName) {
    document.querySelectorAll('.menu-section').forEach(section => {
        section.classList.remove('active');
    });
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.getElementById(tabName).classList.add('active');
    event.target.classList.add('active');
}
</script>

</body>
</html>
