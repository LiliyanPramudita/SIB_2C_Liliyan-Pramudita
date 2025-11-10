<?php
include 'views/header.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT COUNT(*) AS total_employees,
                 SUM(salary) AS total_monthly_salary,
                 ROUND(AVG(EXTRACT(YEAR FROM AGE(CURRENT_DATE, hire_date))), 2) AS avg_years_of_service
          FROM employees;";
$stmt = $db->prepare($query);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>Ringkasan Karyawan</h2>

<div class="dashboard-cards">
    <div class="card">
        <h3>Total Karyawan</h3>
        <div class="number"><?php echo $data['total_employees']; ?></div>
    </div>
    <div class="card">
        <h3>Total Gaji per Bulan</h3>
        <div class="number">Rp <?php echo number_format($data['total_monthly_salary'], 0, ',', '.'); ?></div>
    </div>
    <div class="card">
        <h3>Rata-rata Masa Kerja</h3>
        <div class="number"><?php echo $data['avg_years_of_service']; ?> tahun</div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
