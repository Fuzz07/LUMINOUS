<?php
session_start();
include 'includes/db.php';

// Get cart count
$cartCount = 0;
$userId = $_SESSION['id'] ?? null;
if ($userId) {
    $stmt = $conn->prepare("SELECT SUM(quantity) AS total FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $cartData = $result->fetch_assoc();
    $cartCount = $cartData['total'] ?? 0;
}

// Get filters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

// Build query
$query = "SELECT * FROM products WHERE 1";
$params = [];
$types = '';

if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}

if ($search) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}

// Add sorting
if ($sort === 'price_low') {
    $query .= " ORDER BY price ASC";
} elseif ($sort === 'price_high') {
    $query .= " ORDER BY price DESC";
} elseif ($sort === 'popular') {
    $query .= " ORDER BY id DESC LIMIT 100";
} else {
    $query .= " ORDER BY created_at DESC";
}

$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Get categories for filter
$catStmt = $conn->prepare("SELECT DISTINCT category FROM products ORDER BY category");
$catStmt->execute();
$categories = $catStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - LUMINOUS Jewelry Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/professional.css">
    <link rel="stylesheet" href="assets/css/chatbot.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f9f9f9; }

        /* Navigation */
        .black-navbar {
            display: flex; align-items: center; gap: 15px; background: #000;
            padding: 15px 8%; position: sticky; top: 0; z-index: 100;
        }
        .black-navbar img { height: 40px; }
        .logo-text { color: #ffcc00; font-size: 24px; font-weight: bold; letter-spacing: 2px; }
        .white-navbar {
            display: flex; justify-content: flex-start; gap: 30px; background: #fff;
            padding: 15px 8%; border-bottom: 1px solid #eee; flex-wrap: wrap;
        }
        .white-navbar a { text-decoration: none; color: #333; font-weight: 500; transition: color 0.3s; }
        .white-navbar a:hover { color: #ffcc00; }

        /* Gallery Container */
        .gallery-container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        .gallery-header { text-align: center; margin-bottom: 40px; }
        .gallery-header h1 { font-size: 42px; color: #333; margin-bottom: 10px; letter-spacing: 1px; }
        .gallery-header p { font-size: 16px; color: #666; max-width: 600px; margin: 0 auto; }

        /* Filters Section */
        .gallery-filters {
            background: white; padding: 25px; border-radius: 10px;
            margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .filters-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .filter-group { display: flex; flex-direction: column; }
        .filter-group label { font-weight: 600; color: #333; margin-bottom: 8px; font-size: 14px; text-transform: uppercase; }
        .filter-group select, .filter-group input { padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        .filter-buttons { display: flex; gap: 10px; }
        .filter-buttons button { flex: 1; padding: 12px; border: 1px solid #ddd; background: white; color: #333; cursor: pointer; border-radius: 6px; font-weight: 600; }
        .filter-buttons button:hover, .filter-buttons button.active { background: #ffcc00; color: #000; border-color: #ffcc00; }

        /* Gallery Grid */
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .gallery-item { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; cursor: pointer; }
        .gallery-item:hover { transform: translateY(-8px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .gallery-item-image { width: 100%; height: 280px; position: relative; overflow: hidden; }
        .gallery-item-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
        .gallery-item:hover .gallery-item-image img { transform: scale(1.05); }
        .gallery-item-overlay {
            position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6);
            display: flex; align-items: center; justify-content: center; gap: 15px; opacity: 0; transition: opacity 0.3s;
        }
        .gallery-item:hover .gallery-item-overlay { opacity: 1; }
        .overlay-btn {
            background: #ffcc00; color: #000; border: none; width: 45px; height: 45px; border-radius: 50%;
            cursor: pointer; font-size: 20px; display: flex; align-items: center; justify-content: center; transition: all 0.3s;
        }
        .overlay-btn:hover { background: white; transform: scale(1.1); }
        .gallery-item-info { padding: 20px; }
        .gallery-item-category { font-size: 12px; color: #ffcc00; text-transform: uppercase; font-weight: 700; margin-bottom: 8px; }
        .gallery-item-name { font-size: 16px; font-weight: 600; color: #333; margin-bottom: 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .gallery-item-price { font-size: 18px; font-weight: 700; color: #ffcc00; margin-bottom: 12px; }
        .gallery-item-buttons { display: flex; gap: 8px; }
        .btn-small { flex: 1; padding: 10px; border: 1px solid #ddd; background: white; color: #333; border-radius: 6px; cursor: pointer; font-weight: 600; transition: all 0.3s; }
        .btn-small:hover { background: #ffcc00; color: #000; border-color: #ffcc00; }
        .btn-add-cart { background: #000; color: white; border-color: #000; }
        .btn-add-cart:hover { background: #ffcc00; color: #000; }

        /* Modal Styling */
        .modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.8); backdrop-filter: blur(8px); align-items: center; justify-content: center; z-index: 10000;
        }
        .modal-content {
            background: #fff; max-width: 900px; width: 90%; border-radius: 20px; overflow: hidden;
            display: flex; position: relative; animation: modalPop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes modalPop { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .modal-body { display: flex; width: 100%; flex-wrap: wrap; }
        #modalImage { width: 50%; height: 500px; object-fit: cover; background: #f5f5f5; }
        .modal-info { width: 50%; padding: 40px; display: flex; flex-direction: column; justify-content: center; }
        .close-btn { position: absolute; top: 15px; right: 20px; font-size: 35px; cursor: pointer; color: #333; font-weight: bold; }
        
        .cart-icon-wrapper { position: relative; }
        .cart-count { 
            position: absolute; top: -10px; right: -15px; background: #ffcc00; color: #000; 
            font-size: 11px; font-weight: 800; padding: 2px 6px; border-radius: 10px; border: 1px solid #000;
        }

        @media (max-width: 768px) {
            .modal-body { flex-direction: column; }
            #modalImage { width: 100%; height: 300px; }
            .modal-info { width: 100%; padding: 25px; }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <div class="black-navbar">
        <a href="index.php"><img src="assets/images/logo.png" alt="Logo" /></a>
        <span class="logo-text">LUMINOUS</span>
    </div>

    <nav class="white-navbar">
        <a href="index.php">HOME</a>
        <a href="products.php">PRODUCTS</a>
        <a href="gallery.php" style="color: #ffcc00; font-weight: 700;">GALLERY</a>
        <?php if ($userId): ?>
            <a href="profile.php">PROFILE</a>
            <a href="#" onclick="confirmLogout(event)">LOGOUT</a>
        <?php else: ?>
            <a href="login.php">LOGIN</a>
            <a href="signup.php">REGISTER</a>
        <?php endif; ?>
        <a href="cart.php" style="margin-left: auto;" id="navCart">
            <span class="cart-icon-wrapper">🛒 CART <?php if ($cartCount > 0): ?><span class="cart-count"><?= $cartCount ?></span><?php endif; ?></span>
        </a>
    </nav>

    <div class="gallery-container">
        <div class="gallery-header">
            <h1>✨ Our Collection</h1>
            <p>Discover our exquisite jewelry collection, carefully crafted to bring elegance and beauty to your special moments.</p>
        </div>

        <div class="gallery-filters">
            <form method="GET" id="filterForm">
                <div class="filters-row">
                    <div class="filter-group">
                        <label for="category">Category</label>
                        <select name="category" id="category" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            <?php while ($cat = $categories->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($cat['category']); ?>" <?= ($category === $cat['category']) ? 'selected' : ''; ?>>
                                    <?= ucfirst(htmlspecialchars($cat['category'])); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="sort">Sort By</label>
                        <select name="sort" id="sort" onchange="this.form.submit()">
                            <option value="newest" <?= ($sort === 'newest') ? 'selected' : ''; ?>>Newest</option>
                            <option value="popular" <?= ($sort === 'popular') ? 'selected' : ''; ?>>Most Popular</option>
                            <option value="price_low" <?= ($sort === 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?= ($sort === 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="search">Search</label>
                        <input type="text" name="search" id="search" placeholder="Search items..." value="<?= htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="filter-buttons">
                    <button type="submit">🔍 Search</button>
                    <button type="button" onclick="window.location.href='gallery.php'">↺ Clear Filters</button>
                </div>
            </form>
        </div>

        <?php if ($products->num_rows > 0): ?>
        <div class="gallery-grid" id="galleryGrid">
</xai:function_call.





<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/LUMINOUSS/gallery.php
                <?php while ($item = $products->fetch_assoc()): ?>
                    <div class="gallery-item" 
                         data-id="<?= $item['id'] ?>"
                         data-name="<?= htmlspecialchars($item['name']) ?>"
                         data-price="₱<?= number_format($item['price'], 2) ?>"
                         data-desc="<?= htmlspecialchars($item['description']) ?>"
                         data-image="assets/products/<?= htmlspecialchars($item['image']) ?>">
                        <div class="gallery-item-image">
                            <img src="assets/products/<?= htmlspecialchars($item['image']); ?>" alt="Product">
                            <div class="gallery-item-overlay">
                                <button class="overlay-btn view-btn" title="View Details">👁️</button>
                                <button class="overlay-btn add-btn" title="Add to Cart">🛒</button>
                                <button class="overlay-btn wish-btn" title="Add to Wishlist">❤️</button>
                            </div>
                        </div>
                        <div class="gallery-item-info">
                            <div class="gallery-item-category"><?= ucfirst(htmlspecialchars($item['category'])); ?></div>
                            <div class="gallery-item-name"><?= htmlspecialchars($item['name']); ?></div>
                            <div class="gallery-item-price">₱<?= number_format($item['price'], 2); ?></div>
                            <div class="gallery-item-buttons">
                                <button class="btn-small view-btn">View</button>
                                <button class="btn-small btn-add-cart add-btn">Add</button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding: 100px 20px;">
                <i class="fas fa-search" style="font-size: 60px; color: #ddd; margin-bottom: 20px; display:block;"></i>
                <h2>No items found matching your search.</h2>
                <a href="gallery.php" style="color: #ffcc00; text-decoration: none; font-weight: 700;">View All Collection</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <div class="modal-body">
                <img id="modalImage" src="" alt="Product Image">
                <div class="modal-info">
                    <h2 id="modalName"></h2>
                    <p id="modalDesc"></p>
                    <h3 id="modalPrice" style="font-size: 24px; color: #ffcc00; margin-bottom: 20px;"></h3>
                    <form id="modalForm">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <input type="hidden" name="product_id" id="modalProductId">
                        <input type="hidden" name="variation" value="Standard">
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; margin-bottom: 5px; font-weight: 600;">Quantity:</label>
                            <input type="number" name="quantity" value="1" min="1" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                        </div>
                        <?php if ($userId): ?>
                            <div class="modal-buttons" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <button type="submit" class="btn-add-cart" style="padding: 15px; border-radius: 10px; border: none; font-weight: 700; cursor: pointer; background: #000; color: #fff;">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                                <button type="button" id="buyNowBtn" class="buy-now-btn" style="padding: 15px; border-radius: 10px; border: none; font-weight: 700; cursor: pointer; background: linear-gradient(135deg, #d4a400 0%, #f0c040 100%); color: #000;">
                                    <i class="fas fa-bolt"></i> Buy Now
                                </button>
                            </div>
                        <?php else: ?>
                            <button type="button" onclick="Swal.fire('Please Login', 'You need to be logged in to add items to cart.', 'info').then(() => window.location.href='login.php')" style="width: 100%; padding: 15px; border-radius: 10px; border: none; font-weight: 700; cursor: pointer; background: #555; color: #fff;">
                                Login to Add
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; <?= date('Y'); ?> LUMINOUS Jewelry Store. All rights reserved.</p>
    </footer>

    <script src="assets/js/search.js"></script>
    <script src="assets/js/chatbot.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Realtime search init for gallery
            if (window.realtimeSearch && document.getElementById('galleryGrid')) {
                window.realtimeSearch.initGenericSearch('#search', '#galleryGrid', '.gallery-item');
            }

            const modal = document.getElementById("productModal");
            const closeBtn = document.querySelector(".close-btn");
            const navCart = document.getElementById("navCart");

            // Utility: Show professional toast
            function showToast(text, success = true) {
                Swal.fire({
                    toast: true, position: 'top-end', icon: success ? 'success' : 'error',
                    title: text, showConfirmButton: false, timer: 3000, timerProgressBar: true
                });
            }

            // Fly-to-cart animation
            function flyToCart(imgSource) {
                if (!imgSource || !navCart) return;
                const rect = imgSource.getBoundingClientRect();
                const cartRect = navCart.getBoundingClientRect();

                const clone = imgSource.cloneNode(true);
                clone.style.cssText = `
                    position: fixed; left: ${rect.left}px; top: ${rect.top}px;
                    width: ${rect.width}px; height: ${rect.height}px;
                    z-index: 20000; border-radius: 50%; opacity: 0.8;
                    transition: all 0.8s cubic-bezier(0.19, 1, 0.22, 1); pointer-events: none;
                `;
                document.body.appendChild(clone);

                requestAnimationFrame(() => {
                    clone.style.left = (cartRect.left + 5) + 'px';
                    clone.style.top = (cartRect.top + 5) + 'px';
                    clone.style.width = '20px';
                    clone.style.height = '20px';
                    clone.style.opacity = '0';
                });
                setTimeout(() => clone.remove(), 800);
            }

            // Open Modal
            document.querySelectorAll(".view-btn").forEach(btn => {
                btn.addEventListener("click", (e) => {
                    e.stopPropagation();
                    const card = btn.closest(".gallery-item");
                    document.getElementById("modalImage").src = card.dataset.image;
                    document.getElementById("modalName").textContent = card.dataset.name;
                    document.getElementById("modalPrice").textContent = card.dataset.price;
                    document.getElementById("modalDesc").textContent = card.dataset.desc;
                    document.getElementById("modalProductId").value = card.dataset.id;
                    modal.style.display = "flex";
                });
            });

            // Close Modal
            if(closeBtn) closeBtn.onclick = () => modal.style.display = "none";
            window.onclick = (e) => { if (e.target === modal) modal.style.display = "none"; };

            // Quick Add to Cart
            document.querySelectorAll(".add-btn").forEach(btn => {
                btn.addEventListener("click", (e) => {
                    e.stopPropagation();
                    <?php if (!$userId): ?>
                        Swal.fire('Login Required', 'Please login to add items to cart.', 'info').then(() => window.location.href='login.php');
                    <?php else: ?>
                        const card = btn.closest(".gallery-item");
                        const pid = card.dataset.id;
                        const img = card.querySelector("img");
                        
                        btn.disabled = true;
                        flyToCart(img);

                        const formData = new FormData();
                        formData.append('product_id', pid);
                        formData.append('quantity', 1);
                        formData.append('csrf_token', '<?= generateCSRFToken() ?>');

                        fetch('add_to_cart.php', { method: 'POST', body: formData })
                        .then(res => res.json())
                        .then(data => {
                            btn.disabled = false;
                            if (data.success) {
                                showToast('✓ Added to Bag!');
                                const cartTotal = document.querySelector(".cart-count");
                                if (cartTotal) cartTotal.textContent = data.new_count;
                                else {
                                    const dot = document.createElement('span');
                                    dot.className = 'cart-count';
                                    dot.textContent = data.new_count;
                                    document.querySelector(".cart-icon-wrapper").appendChild(dot);
                                }
                            } else {
                                showToast(data.message, false);
                            }
                        });
                    <?php endif; ?>
                });
            });

            // Add to Wishlist
            document.querySelectorAll(".wish-btn").forEach(btn => {
                btn.addEventListener("click", (e) => {
                    e.stopPropagation();
                    <?php if (!$userId): ?>
                        Swal.fire('Login Required', 'Please login to add to wishlist.', 'info');
                    <?php else: ?>
                        const pid = btn.closest(".gallery-item").dataset.id;
                        fetch('add_to_wishlist.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: `product_id=${pid}&csrf_token=<?= generateCSRFToken() ?>`
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) showToast(data.message);
                            else showToast(data.message, false);
                        });
                    <?php endif; ?>
                });
            });

            // Modal Form Submit
            const modalForm = document.getElementById("modalForm");
            if (modalForm) {
                // Add quantity validation to modal form
                const modalQuantityInput = modalForm.querySelector('input[name="quantity"]');
                if (modalQuantityInput) {
                    modalQuantityInput.addEventListener("change", function() {
                        const value = parseInt(this.value);
                        if (isNaN(value) || value < 1) {
                            this.value = 1;
                            Swal.fire({
                                icon: 'warning',
                                title: 'Invalid Quantity',
                                text: 'Quantity must be at least 1. Zero is not allowed.',
                                confirmButtonColor: '#d4af37',
                                confirmButtonText: 'OK'
                            });
                        }
                    });

                    modalQuantityInput.addEventListener("input", function() {
                        this.value = this.value.replace(/[^0-9]/g, '');
                        
                        // If empty or 0, set to 1
                        if (this.value === '' || parseInt(this.value) === 0) {
                            this.value = 1;
                        }
                    });

                    modalQuantityInput.addEventListener("keydown", function(e) {
                        if (e.key === '-' || e.key === '+' || e.key === 'e' || e.key === 'E') {
                            e.preventDefault();
                        }
                    });

                    // Prevent pasting values that are 0 or invalid
                    modalQuantityInput.addEventListener("paste", function(e) {
                        e.preventDefault();
                        const pasteValue = (e.clipboardData || window.clipboardData).getData('text');
                        const cleanValue = parseInt(pasteValue.replace(/[^0-9]/g, ''));
                        
                        if (isNaN(cleanValue) || cleanValue < 1) {
                            this.value = 1;
                            Swal.fire({
                                icon: 'warning',
                                title: 'Invalid Quantity',
                                text: 'Quantity must be at least 1. Zero is not allowed.',
                                confirmButtonColor: '#d4af37',
                                confirmButtonText: 'OK'
                            });
                        } else {
                            this.value = cleanValue;
                        }
                    });
                }

                modalForm.onsubmit = (e) => {
                    e.preventDefault();
                    
                    // Validate quantity
                    const quantity = parseInt(modalQuantityInput.value);
                    if (isNaN(quantity) || quantity < 1) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid Quantity',
                            text: 'Please select a quantity of at least 1',
                            confirmButtonColor: '#d4af37',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }

                    const formData = new FormData(modalForm);
                    const btn = modalForm.querySelector("button[type='submit']");
                    btn.disabled = true;

                    fetch('add_to_cart.php', { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        btn.disabled = false;
                        if (data.success) {
                            showToast('✓ Added to Bag!');
                            modal.style.display = "none";
                            const cartTotal = document.querySelector(".cart-count");
                            if (cartTotal) cartTotal.textContent = data.new_count;
                            flyToCart(document.getElementById("modalImage"));
                        } else {
                            showToast(data.message, false);
                        }
                    });
                };

                // Buy Now button handler
                const buyNowBtn = document.getElementById("buyNowBtn");
                if (buyNowBtn) {
                    buyNowBtn.onclick = (e) => {
                        e.preventDefault();
                        const productId = document.getElementById("modalProductId").value;
                        window.location.href = `buy_now.php?product_id=${productId}&variation=Standard`;
                    };
                }
            }
        });

        function confirmLogout(event) {
            event.preventDefault();
            
            Swal.fire({
                title: 'Log Out?',
                html: '<p style="color: #666; font-size: 15px;">Are you sure you want to log out?</p>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d4a400',
                cancelButtonColor: '#999',
                confirmButtonText: 'Yes, Log Out',
                cancelButtonText: 'Cancel',
                background: '#fff',
                customClass: {
                    confirmButton: 'logout-confirm-btn',
                    cancelButton: 'logout-cancel-btn',
                    popup: 'logout-popup'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'log_out.php';
                }
            });
        }
    </script>
    <style>
        .logout-popup {
            border-radius: 12px !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15) !important;
        }
        
        .swal2-html-container {
            font-family: 'Poppins', sans-serif !important;
        }
        
        .logout-confirm-btn, .logout-cancel-btn {
            border-radius: 6px !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            padding: 10px 24px !important;
            letter-spacing: 0.5px !important;
            transition: all 0.3s ease !important;
        }
        
        .logout-confirm-btn {
            background: linear-gradient(135deg, #d4a400 0%, #f0c040 100%) !important;
            box-shadow: 0 4px 12px rgba(212, 164, 0, 0.3) !important;
        }
        
        .logout-confirm-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 16px rgba(212, 164, 0, 0.4) !important;
        }
        
        .logout-cancel-btn {
            background: #f0f0f0 !important;
            color: #555 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08) !important;
        }
        
        .logout-cancel-btn:hover {
            background: #e8e8e8 !important;
            transform: translateY(-1px) !important;
        }
    </style>
</body>
</html>
