<?php
session_start();
include 'includes/db.php';

$isLoggedIn = isset($_SESSION['id']);

// ===== CART COUNT =====
$cartCount = 0;
if ($isLoggedIn) {
    $userId = $_SESSION['id'];
    $stmt = $conn->prepare("SELECT SUM(quantity) AS total FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $cartData = $result->fetch_assoc();
    $cartCount = $cartData['total'] ?? 0;
}

// ===== GET CATEGORY AND SEARCH =====
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

// ===== PRODUCT QUERY =====
$query = "SELECT p.*, 
  AVG(r.rating) as avg_rating,
  COUNT(r.id) as review_count
FROM products p 
LEFT JOIN reviews r ON p.id = r.product_id 
WHERE 1";
$params = [];

if ($category) {
    $query .= " AND p.category = ?";
    $params[] = $category;
}
if ($search) {
    $query .= " AND p.name LIKE ?";
    $params[] = "%$search%";
}
$query .= " GROUP BY p.id";

$stmt = $conn->prepare($query);

if ($params) {
    $types = str_repeat("s", count($params));
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMINOUS | Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/professional.css">
    <link rel="stylesheet" href="assets/css/products.css">
    <style>
        /* === Quantity Control === */
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
        }

        .qty-btn {
            background: #000;
            color: #fff;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .qty-btn:hover {
            background: #ffa800;
            color: #000;
        }

        .qty-display {
            width: 50px;
            text-align: center;
            font-size: 16px;
            font-weight: 600;
            border: 1px solid #aaa;
            border-radius: 6px;
            padding: 5px;
            background: #fff;
        }

        /* === Ratings === */
        .rating-display {
            margin: 8px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .stars {
            color: #ffa800;
            font-size: 16px;
        }

        .rating-text {
            color: #666;
            font-weight: 500;
        }

        /* Product buttons styling */
        .product-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 12px;
        }

        .btn.btn-secondary {
            background: linear-gradient(135deg, #d4a400 0%, #f0c040 100%);
            color: #000;
            font-weight: 600;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 95px;
        }

        .btn.btn-secondary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(212, 164, 0, 0.3);
        }

        .btn.btn-secondary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
    <link rel="stylesheet" href="assets/css/chatbot.css">
    <!-- SweetAlert2 injected globally -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.alert = function(message) {
            Swal.fire({
                text: message,
                icon: 'info',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK',
                background: document.body && document.body.classList.contains('dark-mode') ? '#2d2d2d' : '#fff',
                color: document.body && document.body.classList.contains('dark-mode') ? '#fff' : '#000'
            });
        };
    </script>
</head>

<body>

    <!-- Navbar -->
    <div class="black-navbar" id="home">
        <img src="assets/images/logo.png" alt="Logo" />
        <span class="logo-text">LUMINOUS</span>
    </div>

    <nav class="white-navbar">
        <a href="index.php">HOME</a>
        <a href="products.php">DEALS</a>
        <div class="cart-icon-wrapper">
            <i class="fas fa-cart-shopping nav-icon" id="cartIcon" title="Cart"></i>
            <?php if ($cartCount > 0): ?>
                <span class="cart-count"><?= $cartCount ?></span>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Product Header -->
    <section class="product-header">
        <h1><?= $category ? htmlspecialchars($category) : 'All Jewelry' ?></h1>
        <form method="GET" class="product-search">
            <?php if ($category): ?>
                <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
            <?php endif; ?>
            <input type="text" name="search" placeholder="Search jewelry..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </section>

    <!-- Product Grid -->
<section class="product-grid" id="productGrid">
</xai:function_call.





<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/LUMINOUSS/products.php
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()):
                $inStock = (int) $row['quantity'] > 0; ?>
                <div class="product-card" data-id="<?= $row['id'] ?>" data-name="<?= htmlspecialchars($row['name']) ?>"
                    data-desc="<?= htmlspecialchars($row['description']) ?>"
                    data-price="₱<?= number_format($row['price'], 2) ?>"
                    data-image="assets/products/<?= htmlspecialchars($row['image']) ?>">

                    <div class="image-wrapper">
                        <img src="assets/products/<?= htmlspecialchars($row['image']) ?>"
                            alt="<?= htmlspecialchars($row['name']) ?>">
                        <?php if (!$inStock): ?>
                            <span class="sold-out-badge">SOLD OUT</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">
                        <h3><?= htmlspecialchars($row['name']) ?></h3>
                        <p class="price">₱<?= number_format($row['price'], 2) ?></p>

                        <?php if (($row['avg_rating'] ?? 0) > 0): ?>
                            <div class="rating-display">
                                <span
                                    class="stars"><?= str_repeat('★', round($row['avg_rating'])) . str_repeat('☆', 5 - round($row['avg_rating'])) ?></span>
                                <span class="rating-text"><?= number_format($row['avg_rating'], 1) ?>
                                    (<?= $row['review_count'] ?>)</span>
                            </div>
                        <?php endif; ?>

                        <p class="stock <?= $row['quantity'] == 0 ? 'out' : '' ?>">Stock:
                            <?= htmlspecialchars($row['quantity']) ?></p>

                        <form class="add-form" onClick="event.stopPropagation();" <?= !$inStock ? 'style="opacity: 0.5; pointer-events: none;"' : '' ?>>
                            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="variation" value="Standard">
                            <input type="number" name="quantity" value="1" min="1" max="<?= $row['quantity'] ?>"
                                class="qty-input" <?= !$inStock ? 'disabled' : '' ?>>
                            <div class="product-buttons">
                                <?php if (!$isLoggedIn): ?>
                                    <button type="button" class="btn btn-primary login-required" onclick="event.stopPropagation(); alert('Please log in to add items to your cart');" <?= !$inStock ? 'disabled' : '' ?>>
                                        <i class="fas fa-sign-in-alt"></i> Login to Add
                                    </button>
                                <?php else: ?>
                                    <button type="submit" class="btn btn-primary add-bag-btn" <?= !$inStock ? 'disabled' : '' ?>>
                                        <i class="fas fa-cart-plus"></i> <?= $inStock ? 'Add to Bag' : 'Unavailable' ?>
                                    </button>
                                    <button type="button" class="btn btn-secondary buy-now-btn" onclick="event.stopPropagation(); buyNow(<?= $row['id'] ?>, 'Standard');" <?= !$inStock ? 'disabled' : '' ?>>
                                        <i class="fas fa-bolt"></i> Buy Now
                                    </button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-results">No products found.</p>
        <?php endif; ?>
    </section>

    <!-- Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <div class="modal-body">
                <img id="modalImage" src="" alt="Product Image">
                <div class="modal-info">
                    <h2 id="modalName"></h2>
                    <p id="modalDesc"></p>
                    <h3 id="modalPrice"></h3>
                    <form class="add-form">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <input type="hidden" name="product_id" id="modalProductId">
                        <input type="hidden" name="variation" value="Standard">
                        <label>Quantity:</label>
                        <input type="number" name="quantity" value="1" min="1" class="qty-input">
                        <?php if ($isLoggedIn): ?>
                            <button type="submit" class="btn btn-primary add-bag-btn" id="addToCartBtn">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-primary"
                                onclick="alert('Please log in to add items to your cart');">
                                <i class="fas fa-cart-plus"></i> Login Required
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div>
                <div class="brand">
                    <img src="assets/images/logo.png" alt="Luminous Logo">
                    <h3>LUMINOUS</h3>
                </div>
                <p>Discover timeless jewelry crafted with elegance and precision. Embrace brilliance with Luminous creations.</p>
            </div>
            <div>
                <h4>GET TO KNOW US</h4>
                <ul>
                    <li><a href="#">About Luminous</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4>CATEGORIES</h4>
                <ul>
                    <li><a href="#">Necklaces</a></li>
                    <li><a href="#">Bracelets</a></li>
                    <li><a href="#">Earrings</a></li>
                    <li><a href="#">Rings</a></li>
                </ul>
            </div>
            <div class="contact-info">
                <h4>CONTACT INFORMATION</h4>
                <p><i class="fas fa-phone"></i> +63 939 654 0098</p>
                <p><i class="fas fa-envelope"></i> inquiries@luminous.com.ph</p>
                <p><i class="fas fa-map-marker-alt"></i> N4 Highway, Cabanatuan City, Nueva Ecija</p>
            </div>
        </div>
        <div class="bottom-text">© 2025 LUMINOUS. All Rights Reserved.</div>
    </footer>

    <script>
        // Buy Now function
        function buyNow(productId, variation) {
            window.location.href = `buy_now.php?product_id=${productId}&variation=${encodeURIComponent(variation)}`;
        }

        document.addEventListener("DOMContentLoaded", () => {
            const cartIcon = document.getElementById("cartIcon");

            // ======= TOAST NOTIFICATION =======
            function showToast(text, success = true) {
                const existing = document.getElementById('bag-toast');
                if (existing) existing.remove();

                const toast = document.createElement('div');
                toast.id = 'bag-toast';
                toast.innerHTML = `<i class="fas ${success ? 'fa-check-circle' : 'fa-times-circle'}"></i> ${text}`;
                toast.style.cssText = `
                    position: fixed; bottom: 30px; right: 30px;
                    background: ${success ? 'linear-gradient(135deg,#1a7a3c,#22a050)' : 'linear-gradient(135deg,#c0392b,#e74c3c)'};
                    color: #fff; padding: 14px 22px; border-radius: 12px;
                    font-size: 15px; font-weight: 600;
                    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
                    display: flex; align-items: center; gap: 10px;
                    z-index: 99999;
                    animation: slideInRight 0.4s cubic-bezier(0.175,0.885,0.32,1.275) forwards;
                `;
                document.body.appendChild(toast);
                setTimeout(() => {
                    toast.style.animation = 'fadeOutDown 0.4s ease forwards';
                    setTimeout(() => toast.remove(), 400);
                }, 3000);
            }

            // ======= FLY-TO-CART ANIMATION =======
            function flyToCart(imgEl) {
                if (!imgEl || !cartIcon) return;
                const imgRect = imgEl.getBoundingClientRect();
                const cartRect = cartIcon.getBoundingClientRect();

                const clone = imgEl.cloneNode(true);
                clone.style.cssText = `
                    position: fixed;
                    left: ${imgRect.left}px; top: ${imgRect.top}px;
                    width: ${imgRect.width}px; height: ${imgRect.height}px;
                    object-fit: cover; border-radius: 8px;
                    z-index: 99998; pointer-events: none;
                    transition: all 0.85s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                    opacity: 1;
                `;
                document.body.appendChild(clone);
                requestAnimationFrame(() => requestAnimationFrame(() => {
                    clone.style.left = cartRect.left + 'px';
                    clone.style.top = cartRect.top + 'px';
                    clone.style.width = '24px';
                    clone.style.height = '24px';
                    clone.style.opacity = '0';
                    clone.style.borderRadius = '50%';
                }));
                setTimeout(() => clone.remove(), 900);

                // Bounce cart icon
                cartIcon.style.transition = 'transform 0.2s';
                setTimeout(() => { cartIcon.style.transform = 'scale(1.4)'; }, 700);
                setTimeout(() => { cartIcon.style.transform = 'scale(1)'; }, 950);
            }

            // ======= QUANTITY VALIDATION =======
            document.querySelectorAll(".qty-input").forEach(input => {
                // Prevent entering 0 or negative numbers
                input.addEventListener("change", function() {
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

                input.addEventListener("input", function() {
                    // Remove any non-numeric characters
                    this.value = this.value.replace(/[^0-9]/g, '');
                    
                    // If empty or 0, set to 1
                    if (this.value === '' || parseInt(this.value) === 0) {
                        this.value = 1;
                    }
                });

                input.addEventListener("keydown", function(e) {
                    // Prevent minus key, plus key, and e key
                    if (e.key === '-' || e.key === '+' || e.key === 'e' || e.key === 'E') {
                        e.preventDefault();
                    }
                });

                // Prevent pasting values that are 0 or invalid
                input.addEventListener("paste", function(e) {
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
                });
            });

            // ======= ADD TO BAG FORMS =======
            document.querySelectorAll(".add-form").forEach(form => {
                form.addEventListener("submit", e => {
                    e.preventDefault();

                    // Validate quantity before submission
                    const qtyInput = form.querySelector('.qty-input');
                    const quantity = parseInt(qtyInput.value);
                    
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

                    const btn = form.querySelector('.add-bag-btn');
                    const card = form.closest(".product-card");
                    let img = card ? card.querySelector("img") : null;
                    
                    // If modal, get the modal image
                    if (!img && form.closest(".modal")) {
                        img = document.getElementById("modalImage");
                    }

                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
                    }

                    // Trigger fly animation immediately
                    flyToCart(img);

                    const formData = new FormData(form);

                    fetch("add_to_cart.php", { method: "POST", body: formData })
                        .then(res => res.json())
                        .then(data => {
                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Bag';
                            }
                            if (data.success) {
                                // Update cart badge
                                let countEl = document.querySelector(".cart-count");
                                if (countEl) { countEl.textContent = data.new_count; }
                                else {
                                    const badge = document.createElement('span');
                                    badge.className = 'cart-count';
                                    badge.textContent = data.new_count;
                                    document.querySelector('.cart-icon-wrapper').appendChild(badge);
                                }
                                showToast('Added to your bag! 🛍️', true);
                            } else {
                                showToast(data.message || 'Could not add item.', false);
                            }
                        })
                        .catch(() => {
                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Bag';
                            }
                            showToast('Connection error. Please try again.', false);
                        });
                });
            });

            // Cart icon click
            if (cartIcon) cartIcon.addEventListener("click", () => window.location.href = "cart.php");
        });

        // ======= MODAL LOGIC =======
        document.addEventListener("DOMContentLoaded", () => {
            const modal = document.getElementById("productModal");
            const closeBtn = document.querySelector(".close-btn");
            const productCards = document.querySelectorAll(".product-card");
            const modalImage = document.getElementById("modalImage");
            const modalName = document.getElementById("modalName");
            const modalDesc = document.getElementById("modalDesc");
            const modalPrice = document.getElementById("modalPrice");
            const modalProductId = document.getElementById("modalProductId");

            productCards.forEach(card => {
                card.addEventListener("click", () => {
                    modalImage.src = card.dataset.image;
                    modalName.textContent = card.dataset.name;
                    modalDesc.textContent = card.dataset.desc;
                    modalPrice.textContent = card.dataset.price;
                    modalProductId.value = card.dataset.id;
                    modal.style.display = "flex";
                });
            });

            closeBtn.addEventListener("click", () => modal.style.display = "none");
            window.addEventListener("click", e => { if (e.target === modal) modal.style.display = "none"; });
        });
    </script>

    <style>
        @keyframes slideInRight {
            from { transform: translateX(120px); opacity: 0; }
            to   { transform: translateX(0);     opacity: 1; }
        }
        @keyframes fadeOutDown {
            from { transform: translateY(0);   opacity: 1; }
            to   { transform: translateY(20px); opacity: 0; }
        }
    </style>

    <script src="assets/js/search.js"></script>
    <script src="assets/js/chatbot.js"></script>
</body>

</html>
