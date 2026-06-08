<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKMHub</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="app-container">

        <!-- Sidebar -->
        <aside class="sidebar">
            <h2 class="logo">UKMHub</h2>

            <nav class="menu">
                <a href="home.php" class="active">Home</a>
                <a href="myorder.php">MyOrder</a>
                <a href="account.php">Account</a>
            </nav>

            <div class="support-card">
                <h3>Dukung UKM Kampus!</h3>
                <p>Belanja produk dan jasa mahasiswa UNTAG.</p>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <h1>Halo, Selamat Datang 👋</h1>
                    <p>Temukan produk dan jasa dari UKM UNTAG Surabaya.</p>
                </div>

                <input type="text" placeholder="Cari produk atau jasa...">
            </header>

            <section class="hero">
                <div>
                    <h2>Dukung dan belanja produk & jasa dari UKM kampus!</h2>
                    <p>Pesan lebih mudah, rapi, dan langsung dari penjual.</p>
                    <button>Belanja Sekarang</button>
                </div>
            </section>

            <section class="section">
                <div class="section-title">
                    <h2>Kategori</h2>
                    <a href="#">Lihat Semua</a>
                </div>

                <div class="category-grid">
                    <div class="category-card">
                        <span>🛠️</span>
                        <p>Service</p>
                    </div>

                    <div class="category-card">
                        <span>👕</span>
                        <p>Merchandise</p>
                    </div>

                    <div class="category-card disabled">
                        <span>🍛</span>
                        <p>Makanan</p>
                        <small>Coming Soon</small>
                    </div>

                    <div class="category-card disabled">
                        <span>🥤</span>
                        <p>Minuman</p>
                        <small>Coming Soon</small>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="section-title">
                    <h2>Rekomendasi Produk</h2>
                    <a href="#">Lihat Semua</a>
                </div>

                <div class="product-grid">
                    <a href="product-detail.php" class="product-card product-link">
                        <div class="product-img">👜</div>
                        <h3>Totebag Custom</h3>
                        <p>Merchandise - UKM Creative</p>
                        <strong>Rp35.000</strong>
                    </a>

                    <div class="product-card">
                        <div class="product-img">👕</div>
                        <h3>Kaos UKM</h3>
                        <p>Merchandise - UKM Sport</p>
                        <strong>Rp75.000</strong>
                    </div>

                    <div class="product-card">
                        <div class="product-img">🎨</div>
                        <h3>Jasa Desain Poster</h3>
                        <p>Service - UKM K3</p>
                        <strong>Rp25.000</strong>
                    </div>

                    <div class="product-card">
                        <div class="product-img">📸</div>
                        <h3>Jasa Dokumentasi</h3>
                        <p>Service - UKM Media</p>
                        <strong>Rp50.000</strong>
                    </div>
                </div>
            </section>

        </main>

        <!-- Right Panel -->
        <aside class="right-panel">
            <h2>My Cart</h2>

            <div class="cart-item">
                <p>Totebag Custom</p>
                <span>Rp35.000</span>
            </div>

            <div class="cart-item">
                <p>Jasa Desain Poster</p>
                <span>Rp25.000</span>
            </div>

            <div class="cart-total">
                <p>Sub Total</p>
                <strong>Rp60.000</strong>
            </div>

            <div class="cart-item">
                <p>Admin Fee</p>
                <span>Rp1.500</span>
            </div>

            <div class="cart-total">
                <p>Total Payment</p>
                <strong>Rp61.500</strong>
            </div>

            <div class="pickup-info">
                <h3>Payment Summary</h3>
                <p>💳 Cash</p>
                <p>🏦 Transfer</p>
                <p>🤝 COD / Pick-up</p>
            </div>

            <a href="checkout.php" class="checkout-btn checkout-link">Make An Order Now</a>
        </aside>

    </div>
    
    <nav class="mobile-nav">
        <a href="home.php" class="active">Home</a>
        <a href="myorder.php">MyOrder</a>
        <a href="account.php">Account</a>
    </nav>

</body>
</html>