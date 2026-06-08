<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKMHub - Account</title>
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
            <a href="account.php" class="active">Account</a>
        </nav>

        <div class="support-card">
            <h3>Dukung UKM Kampus!</h3>
            <p>Belanja produk dan jasa mahasiswa UNTAG.</p>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <section class="account-header">
            <h1>Account</h1>

            <div class="profile-photo">
                👤
            </div>

            <button class="change-photo-btn">Pilih Gambar</button>
        </section>

        <section class="account-card">
            <div class="form-group">
                <label>Name</label>
                <input type="text" value="Nana">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" value="nana123@gmail.com">
            </div>

            <div class="form-group">
                <label>No. Handphone</label>
                <input type="text" value="081234567891">
            </div>

            <div class="form-group">
                <label>Role</label>
                <input type="text" value="Buyer" disabled>
            </div>

            <button class="save-btn">Simpan Perubahan</button>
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
        <a href="myorder.php">MyOrder</a>
        <a href="account.php" class="active">Account</a>
    </nav>
    
</body>
</html>