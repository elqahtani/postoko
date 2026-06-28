<?php
/** Menu samping (sidebar). */
$active = basename($_SERVER['PHP_SELF']);
function nav_active(string $file, string $active): string
{
    return $file === $active ? 'active' : '';
}
?>
<aside class="sidebar text-white">
    <div class="brand px-3 py-3">
        <i class="bi bi-shop"></i> <span>POS Toko</span>
    </div>
    <ul class="nav flex-column px-2">
        <li class="nav-item">
            <a class="nav-link <?= nav_active('dashboard.php', $active) ?>" href="dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= nav_active('kasir.php', $active) ?>" href="kasir.php">
                <i class="bi bi-cart-check"></i> Kasir
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= nav_active('produk.php', $active) ?>" href="produk.php">
                <i class="bi bi-box-seam"></i> Produk
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= nav_active('kategori.php', $active) ?>" href="kategori.php">
                <i class="bi bi-tags"></i> Kategori
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= nav_active('transaksi.php', $active) ?>" href="transaksi.php">
                <i class="bi bi-receipt"></i> Riwayat Transaksi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= nav_active('laporan.php', $active) ?>" href="laporan.php">
                <i class="bi bi-bar-chart-line"></i> Laporan
            </a>
        </li>
    </ul>
    <div class="mt-auto px-2 pb-3">
        <a class="nav-link text-warning" href="logout.php">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</aside>
