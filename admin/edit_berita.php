<?php
require_once 'includes/auth_check.php';
require_once '../includes/db_connect.php';

// Cek apakah ada parameter id yang dikirim
if (!isset($_GET['id'])) {
    header("Location: kelola_berita.php");
    exit();
}

$id = intval($_GET['id']);
$pesan_error = '';

// Ambil data artikel berdasarkan ID
$sql = "SELECT * FROM articles WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "Artikel tidak ditemukan!";
    exit();
}

$artikel = $result->fetch_assoc();

// Tangani submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $konten = trim($_POST['konten']);
    $category_id = intval($_POST['category_id']);

    if ($judul === '' || $konten === '') {
        $pesan_error = "Judul dan konten tidak boleh kosong.";
    } else {
        // Update artikel
        $sql_update = "UPDATE articles SET judul = ?, konten = ?, category_id = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ssii", $judul, $konten, $category_id, $id);

        if ($stmt_update->execute()) {
            header("Location: kelola_berita.php?status=edit_success");
            exit();
        } else {
            $pesan_error = "Gagal mengupdate artikel.";
        }
    }
}

// Ambil semua kategori untuk dropdown
$kategori_result = $conn->query("SELECT id, nama_kategori FROM categories");

// Layout
$page_title = "Edit Artikel";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<h1 class="mt-4 fw-bold">Edit Artikel</h1>

<?php if ($pesan_error): ?>
    <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
<?php endif; ?>

<form action="" method="post">
    <div class="mb-3">
        <label for="judul" class="form-label">Judul Artikel</label>
        <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($artikel['judul']); ?>" required>
    </div>

    <div class="mb-3">
        <label for="konten" class="form-label">Isi Konten</label>
        <textarea class="form-control" id="konten" name="konten" rows="8" required><?php echo htmlspecialchars($artikel['konten']); ?></textarea>
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Kategori</label>
        <select class="form-select" id="category_id" name="category_id" required>
            <?php while($kategori = $kategori_result->fetch_assoc()): ?>
                <option value="<?php echo $kategori['id']; ?>" <?php echo $kategori['id'] == $artikel['category_id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
    <a href="kelola_berita.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
require_once 'includes/footer.php';
$conn->close();
?>