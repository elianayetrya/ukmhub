<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKMHub - MyOrder</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app-container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2 class="logo">UKMHub</h2>

        <nav class="menu">
            <a href="home.php">Home</a>
            <a href="myorder.php" class="active">MyOrder</a>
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
                <h1>MyOrder</h1>
                <p>Lihat status pesanan produk dan jasa kamu.</p>
            </div>

            <input type="text" placeholder="Cari pesanan...">
        </header>

        <section class="order-tabs">
            <button class="active">All</button>
            <button>Process</button>
            <button>Done</button>
            <button>Cancel</button>
        </section>

        <section class="order-list">

            <div class="order-card">
                <div class="order-img">👜</div>

                <div class="order-info">
                    <h3>#ORD-240501</h3>
                    <p>Totebag Custom</p>
                    <strong>Rp35.000</strong>
                </div>

                <div class="order-status process">Process</div>
            </div>

            <div class="order-card">
                <div class="order-img">🎨</div>

                <div class="order-info">
                    <h3>#ORD-240502</h3>
                    <p>Jasa Desain Poster</p>
                    <strong>Rp25.000</strong>
                </div>

                <div class="order-status done">Done</div>
            </div>

            <div class="order-card">
                <div class="order-img">👕</div>

                <div class="order-info">
                    <h3>#ORD-240503</h3>
                    <p>Kaos UKM</p>
                    <strong>Rp75.000</strong>
                </div>

                <div class="order-status cancel">Cancel</div>
            </div>

        </section>

    </main>

    <!-- Right Panel -->
    <aside class="right-panel">
        <h2>My Cart</h2>

        <div class="cart-total">
            <p>Sub Total</p>
            <strong>Rp0</strong>
        </div>

        <div class="cart-item">
            <p>Admin Fee</p>
            <span>Rp0</span>
        </div>

        <div class="cart-total">
            <p>Total Payment</p>
            <strong>Rp0</strong>
        </div>

        <div class="pickup-info">
            <h3>Payment Summary</h3>
            <p>💳 Cash</p>
            <p>🏦 Transfer</p>
            <p>🤝 COD / Pick-up</p>
        </div>

        <button class="checkout-btn">Make An Order Now</button>
    </aside>

</div>

    <nav class="mobile-nav">
        <a href="home.php">Home</a>
        <a href="myorder.php" class="active">MyOrder</a>
        <a href="account.php">Account</a>
    </nav>

</body>
</html>