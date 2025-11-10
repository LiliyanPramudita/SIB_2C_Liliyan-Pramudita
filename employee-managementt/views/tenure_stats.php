<?php
include 'views/header.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$query = "
    SELECT 
        CASE 
            WHEN EXTRACT(YEAR FROM AGE(CURRENT_DATE, hire_date)) < 1 THEN 'Junior'
            WHEN EXTRACT(YEAR FROM AGE(CURRENT_DATE, hire_date)) BETWEEN 1 AND 3 THEN 'Middle'
            ELSE 'Senior'
        END AS experience_level,
        COUNT(*) AS total_employees
    FROM employees
    GROUP BY experience_level
    ORDER BY experience_level;
";

$stmt = $db->prepare($query);
$stmt->execute();
$stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Statistik Masa Kerja Karyawan</h2>

<!-- Penjelasan kategori masa kerja -->
<div style="background:#f0f4ff; padding:1rem 1.5rem; border-left:4px solid #667eea; border-radius:8px; margin-bottom:1.5rem;">
    <h3 style="margin-bottom:0.5rem;">📘 Keterangan Kategori Masa Kerja:</h3>
    <ul style="margin-left:1.5rem; line-height:1.8;">
        <li><strong>Junior</strong> → Masa kerja kurang dari <strong>1 tahun</strong></li>
        <li><strong>Middle</strong> → Masa kerja antara <strong>1 sampai 3 tahun</strong></li>
        <li><strong>Senior</strong> → Masa kerja lebih dari <strong>3 tahun</strong></li>
    </ul>
</div>

<p style="margin-bottom: 1.5rem; color: #666;">
    Data berikut menunjukkan jumlah karyawan berdasarkan kategori masa kerja mereka,
    dihitung dari tanggal mulai bekerja (<code>hire_date</code>).
</p>

<?php if (count($stats) > 0): ?>

<!-- Kartu Statistik -->
<div class="dashboard-cards">
    <?php 
        $total_karyawan = array_sum(array_column($stats, 'total_employees')); 
    ?>
    <div class="card" style="border-left: 4px solid #764ba2;">
        <h3>Total Karyawan</h3>
        <div class="number"><?php echo $total_karyawan; ?></div>
    </div>

    <?php foreach ($stats as $row): ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row['experience_level']); ?></h3>
            <div class="number"><?php echo $row['total_employees']; ?> orang</div>
        </div>
    <?php endforeach; ?>
</div>

<?php else: ?>
<!-- Jika tidak ada data -->
<div style="text-align:center; padding:3rem; background:#f8f9fa; border-radius:8px;">
    <p style="font-size:1.2rem; color:#666;">Tidak ada data karyawan yang ditemukan.</p>
    <p style="color:#999;">Pastikan tabel <code>employees</code> sudah memiliki data tanggal mulai kerja (<code>hire_date</code>).</p>
    <a href="index.php?action=create" class="btn btn-primary" style="margin-top:1rem;">Tambah Karyawan</a>
</div>
<?php endif; ?>

<!-- Informasi tambahan -->
<div style="margin-top: 2rem; padding: 1rem; background: #e7f3ff; border-radius: 5px;">
    <strong>Informasi:</strong> Data ini dihasilkan menggunakan fungsi agregat 
    <code>COUNT()</code> dan ekspresi <code>CASE WHEN</code> untuk mengelompokkan
    masa kerja karyawan menjadi kategori <em>Junior</em>, <em>Middle</em>, dan <em>Senior</em>.
</div>

<?php include 'views/footer.php'; ?>