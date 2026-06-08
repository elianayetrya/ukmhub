<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKMHub - Checkout</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app-container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2 class="logo">UKMHub</h2>

        <nav class="menu">
            <a href="home.php">Home</a>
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

        <a href="product-detail.php" class="back-link">← Kembali</a>

        <header class="checkout-header">
            <h1>Checkout</h1>
            <p>Periksa kembali pesanan sebelum membuat order.</p>
        </header>

        <section class="checkout-layout">

            <!-- Ringkasan Produk -->
            <div class="checkout-card">
                <h2>Ringkasan Pesanan</h2>

                <div class="checkout-item">
                    <div class="checkout-img">👜</div>
                    <div>
                        <h3>Totebag Custom</h3>
                        <p>Merchandise - UKM Creative</p>
                        <span>1 x Rp35.000</span>
                    </div>
                    <strong>Rp35.000</strong>
                </div>

                <div class="checkout-item">
                    <div class="checkout-img">🎨</div>
                    <div>
                        <h3>Jasa Desain Poster</h3>
                        <p>Service - UKM K3</p>
                        <span>1 x Rp25.000</span>
                    </div>
                    <strong>Rp25.000</strong>
                </div>
            </div>

            <!-- Form Checkout -->
            <div class="checkout-card">
                <h2>Detail Pemesanan</h2>

                <div class="checkout-form-group">
                    <label>Nama Pembeli</label>
                    <input type="text" value="Nana">
                </div>

                <div class="checkout-form-group">
                    <label>No. Handphone</label>
                    <input type="text" value="081234567891">
                </div>

                <div class="checkout-form-group">
                    <label>Metode Pembayaran</label>
                    <select>
                        <option>Cash</option>
                        <option>Transfer Langsung ke Penjual</option>
                    </select>
                </div>

                <div class="checkout-form-group">
                    <label>Metode Pengambilan</label>
                    <select>
                        <option>COD / Pick-up di Kampus</option>
                    </select>
                </div>

                <div class="checkout-form-group">
                    <label>Catatan untuk Penjual</label>
                    <textarea placeholder="Contoh: ambil jam 12.00 di depan sekretariat UKM..."></textarea>
                </div>

                <div class="checkout-summary">
                    <div>
                        <span>Sub Total</span>
                        <strong>Rp60.000</strong>
                    </div>
                    <div>
                        <span>Admin Fee</span>
                        <strong>Rp1.500</strong>
                    </div>
                    <div class="summary-total">
                        <span>Total Payment</span>
                        <strong>Rp61.500</strong>
                    </div>
                </div>

                <a href="myorder.php" class="place-order-btn">Make An Order Now</a>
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
    </aside>

</div>

    <nav class="mobile-nav">
        <a href="home.php" class="active">Home</a>
        <a href="myorder.php">MyOrder</a>
        <a href="account.php">Account</a>
    </nav>
    
</body>
</html>