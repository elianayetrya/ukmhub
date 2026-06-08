<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKMHub - Detail Produk</title>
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

        <a href="home.php" class="back-link">← Kembali</a>

        <section class="detail-container">

            <div class="detail-image">
                👜
            </div>

            <div class="detail-info">
                <p class="product-category">Merchandise - UKM Creative</p>
                <h1>Totebag Custom</h1>
                <h2>Rp35.000</h2>

                <p class="detail-description">
                    Totebag custom dengan desain sesuai kebutuhan kegiatan kampus.
                    Cocok digunakan untuk merchandise event, hadiah, maupun kebutuhan organisasi.
                </p>

                <div class="detail-box">
                    <p><strong>Penjual:</strong> UKM Creative</p>
                    <p><strong>Stok:</strong> 20 pcs</p>
                    <p><strong>Metode:</strong> Cash / Transfer</p>
                    <p><strong>Pengambilan:</strong> COD / Pick-up di kampus</p>
                </div>

                <div class="quantity-box">
                    <button>-</button>
                    <span>1</span>
                    <button>+</button>
                </div>

                <button class="add-cart-btn">Tambah ke Keranjang</button>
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

        <div class="cart-total">
            <p>Sub Total</p>
            <strong>Rp35.000</strong>
        </div>

        <div class="cart-item">
            <p>Admin Fee</p>
            <span>Rp1.500</span>
        </div>

        <div class="cart-total">
            <p>Total Payment</p>
            <strong>Rp36.500</strong>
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