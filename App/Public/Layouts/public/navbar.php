
<style>.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 40px;
    background: #ffffff;
    border-bottom: 1px solid #ddd;
}

.logo {
    font-size: 22px;
    font-weight: bold;
}

.nav-menu,
.nav-account {
    display: flex;
    gap: 20px;
}

.navbar a {
    text-decoration: none;
    color: #333;
}</style>

<nav class="navbar">

    <div class="logo">
        Hibrizi Store
    </div>

    <div class="nav-menu">
        <a href="index.php?action=beranda">Beranda</a>
        <a href="index.php?action=iphone">iPhone</a>
        <a href="index.php?action=android">Android</a>
    </div>

    <div class="nav-account">

        <!-- Menampilkan opsi login atau logout berdasarkan status login pengguna -->
        <?php if (isset($_SESSION['user'])): ?>

            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                <a href="index.php?action=dashboard">Dashboard</a>
            <?php endif; ?>

            <span>
                Halo, <?= htmlspecialchars($_SESSION['user']['name']) ?>
            </span>

            <a href="index.php?action=logout">Logout</a>

        <?php else: ?>

            <a href="index.php?action=login">Login</a>
            <a href="index.php?action=register">Daftar</a>

        <?php endif; ?>
    </div>

</nav>
