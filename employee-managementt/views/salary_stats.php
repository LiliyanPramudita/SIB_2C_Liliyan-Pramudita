<?php
include 'views/header.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT department, ROUND(AVG(salary)) AS avg_salary, 
                 MAX(salary) AS highest_salary, MIN(salary) AS lowest_salary
          FROM employees
          GROUP BY department
          ORDER BY department;";
$stmt = $db->prepare($query);
$stmt->execute();
?>

<h2>Statistik Gaji per Departemen</h2>
<table class="data-table">
    <thead>
        <tr>
            <th>Departemen</th>
            <th>Rata-rata Gaji</th>
            <th>Gaji Tertinggi</th>
            <th>Gaji Terendah</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><strong><?php echo htmlspecialchars($row['department']); ?></strong></td>
            <td>Rp <?php echo number_format($row['avg_salary'], 0, ',', '.'); ?></td>
            <td>Rp <?php echo number_format($row['highest_salary'], 0, ',', '.'); ?></td>
            <td>Rp <?php echo number_format($row['lowest_salary'], 0, ',', '.'); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'views/footer.php'; ?>
