<?php
include 'includes/header.php'; // Session sudah dimulai di sini

// Data produk sementara (sama seperti di index.php)
// Di aplikasi nyata, ini akan diambil dari database berdasarkan ID
$products = [
    1 => ['name' => 'Roti Anniversary Spesial', 'price' => 150000, 'image' => 'Roti Aniversery.jpg'],
    2 => ['name' => 'Roti Labubu Lucu', 'price' => 120000, 'image' => 'Roti Labubu.jpg'],
    3 => ['name' => 'Roti Motor Keren', 'price' => 135000, 'image' => 'Roti motor.jpg'],
    4 => ['name' => 'Roti Ulang Tahun Bentuk', 'price' => 160000, 'image' => 'Roti Ulang Tahun Bentuk.jpg'],
    5 => ['name' => 'Roti Ulang Tahun Klasik', 'price' => 140000, 'image' => 'Roti Ulang tahun.jpg'],
];

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Logika untuk memproses aksi (tambah, hapus, update, clear)
$action = $_GET['action'] ?? ''; // PHP 7+ null coalesce operator
$id = $_GET['id'] ?? 0;

switch ($action) {
    case 'add':
        if (isset($products[$id])) {
            if (isset($_SESSION['cart'][$id])) {
                // Jika produk sudah ada, tambah jumlahnya
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                // Jika belum ada, tambahkan ke keranjang
                $_SESSION['cart'][$id] = [
                    'name' => $products[$id]['name'],
                    'price' => $products[$id]['price'],
                    'image' => $products[$id]['image'],
                    'quantity' => 1
                ];
            }
        }
        // Arahkan ke halaman keranjang untuk melihat hasilnya
        header('Location: cart.php');
        exit;

    case 'remove':
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: cart.php');
        exit;

    case 'clear':
        $_SESSION['cart'] = [];
        header('Location: cart.php');
        exit;
    
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $update_id = $_POST['id'];
            $quantity = (int)$_POST['quantity'];

            if (isset($_SESSION['cart'][$update_id])) {
                if ($quantity > 0) {
                    $_SESSION['cart'][$update_id]['quantity'] = $quantity;
                } else {
                    // Hapus jika kuantitas 0 atau kurang
                    unset($_SESSION['cart'][$update_id]);
                }
            }
        }
        header('Location: cart.php');
        exit;
}

?>

<div class="container">
    <h2 class="section-title text-center mb-5">Keranjang Belanja Anda</h2>

    <?php if (empty($_SESSION['cart'])):
    ?>
        <div class="text-center">
            <div class="alert alert-info alert-dismissible fade show d-inline-block" role="alert">
                <i class="bi bi-cart-x fs-1 mb-3 d-block"></i>
                <h5>Keranjang Anda Kosong</h5>
                <p>Yuk, mulai belanja sekarang!</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <div class="mt-4">
                <a href="index.php" class="btn btn-hero"><i class="bi bi-shop me-2"></i>Mulai Belanja</a>
            </div>
        </div>
    <?php else:
    ?>
        <div class="checkout-section">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="border-top-0">Gambar</th>
                            <th class="border-top-0">Produk</th>
                            <th class="border-top-0">Harga</th>
                            <th class="border-top-0">Jumlah</th>
                            <th class="border-top-0">Subtotal</th>
                            <th class="border-top-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grand_total = 0;
                        foreach ($_SESSION['cart'] as $id => $item):
                            $subtotal = $item['price'] * $item['quantity'];
                            $grand_total += $subtotal;
                        ?>
                        <tr>
                            <td>
                                <img src="asset/img/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="img-fluid rounded" style="max-height: 80px; object-fit: cover;">
                            </td>
                            <td>
                                <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                            </td>
                            <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                            <td>
                                <form action="cart.php?action=update" method="post" class="d-flex align-items-center">
                                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" class="form-control" min="1" style="width: 80px;">
                                    <button type="submit" class="btn btn-outline-secondary ms-2"><i class="bi bi-arrow-repeat"></i></button>
                                </form>
                            </td>
                            <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                            <td>
                                <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus item ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end border-top-0"><strong>Grand Total</strong></td>
                            <td colspan="2" class="border-top-0"><strong>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between mt-4 gap-3">
            <a href="index.php" class="btn btn-outline-secondary flex-fill me-2"><i class="bi bi-arrow-left me-2"></i>Lanjutkan Belanja</a>
            <div class="d-flex flex-wrap gap-2">
                <a href="cart.php?action=clear" class="btn btn-outline-warning flex-fill" onclick="return confirm('Yakin ingin mengosongkan keranjang?')"><i class="bi bi-trash me-2"></i>Kosongkan</a>
                <a href="checkout.php" class="btn btn-hero flex-fill"><i class="bi bi-credit-card me-2"></i>Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>