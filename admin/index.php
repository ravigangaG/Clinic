<?php
session_start();
require_once '../api/config.php';
require_once '../api/AppointmentManager.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$pdo = getDBConnection();
$manager = new AppointmentManager($pdo);

// Sorting and Searching
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'created_at';
$order = $_GET['order'] ?? 'DESC';

// Stats for INT306
$totalAppts = $manager->countAppointments();
$opdAppts = $manager->countByService('opd');
$emergencyAppts = $manager->countByService('emergency');

$todayStmt = $pdo->query("SELECT COUNT(*) FROM appointments WHERE DATE(appointment_date) = CURDATE()");
$todayAppts = $todayStmt->fetchColumn();

// Fetch appointments using OOP
$appointments = $manager->getAllAppointments($search);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Primary Health Care Centre</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; background: white; padding: 1rem 2rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        h1 { color: #1e293b; margin: 0; font-size: 1.5rem; }
        .logout-btn { color: #ef4444; text-decoration: none; font-weight: 600; }
        
        .controls { display: flex; justify-content: space-between; margin-bottom: 1.5rem; gap: 10px; flex-wrap: wrap; }
        .search-box { flex: 1; min-width: 300px; display: flex; }
        .search-box input { flex: 1; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px 0 0 8px; outline: none; }
        .search-box button { padding: 0.75rem 1.5rem; background: #3b82f6; border: none; color: white; border-radius: 0 8px 8px 0; cursor: pointer; }
        
        .actions { display: flex; gap: 10px; }
        .btn { padding: 0.75rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .btn-export { background: #10b981; color: white; }
        
        .appointments-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .appointments-table th { background: #f1f5f9; text-align: left; padding: 1rem; color: #64748b; font-weight: 600; }
        .appointments-table td { padding: 1rem; border-top: 1px solid #f1f5f9; color: #334155; }
        .appointments-table tr:hover { background: #f8fafc; }
        
        .service-tag { background: #dbeafe; color: #1d4ed8; padding: 4px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
        .date-cell { font-weight: 600; color: #1e293b; }
        
        .sort-link { text-decoration: none; color: inherit; display: flex; align-items: center; gap: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa-solid fa-hospital-user"></i> Appointments Dashboard</h1>
            <div>
                <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_user']); ?></strong></span>
                <a href="logout.php" class="logout-btn ml-3" style="margin-left: 15px;">Logout</a>
            </div>
        </div>

        <!-- Dashboard Stats Cards for INT306 -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 2rem;">
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #3b82f6;">
                <h3 style="margin: 0; color: #64748b; font-size: 0.9rem; text-transform: uppercase;">Total Appointments</h3>
                <p style="margin: 10px 0 0 0; font-size: 2rem; font-weight: bold; color: #1e293b;"><?php echo $totalAppts; ?></p>
            </div>
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #10b981;">
                <h3 style="margin: 0; color: #64748b; font-size: 0.9rem; text-transform: uppercase;">Today's Appointments</h3>
                <p style="margin: 10px 0 0 0; font-size: 2rem; font-weight: bold; color: #1e293b;"><?php echo $todayAppts; ?></p>
            </div>
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #f59e0b;">
                <h3 style="margin: 0; color: #64748b; font-size: 0.9rem; text-transform: uppercase;">OPD Consultations</h3>
                <p style="margin: 10px 0 0 0; font-size: 2rem; font-weight: bold; color: #1e293b;"><?php echo $opdAppts; ?></p>
            </div>
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #ef4444;">
                <h3 style="margin: 0; color: #64748b; font-size: 0.9rem; text-transform: uppercase;">Emergency Cases</h3>
                <p style="margin: 10px 0 0 0; font-size: 2rem; font-weight: bold; color: #1e293b;"><?php echo $emergencyAppts; ?></p>
            </div>
        </div>

        <div class="controls">
            <form class="search-box" method="GET">
                <input type="text" name="search" placeholder="Search by name, phone or email..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit"><i class="fa-solid fa-search"></i></button>
            </form>
            
            <div class="actions">
                <a href="export.php" class="btn btn-export"><i class="fa-solid fa-file-export"></i> Export CSV</a>
            </div>
        </div>

        <table class="appointments-table">
            <thead>
                <tr>
                    <th><a href="?sort=patient_name&order=<?php echo $order === 'ASC' ? 'DESC' : 'ASC'; ?>" class="sort-link">Patient Name <i class="fa-solid fa-sort"></i></a></th>
                    <th>Contact Info</th>
                    <th><a href="?sort=service&order=<?php echo $order === 'ASC' ? 'DESC' : 'ASC'; ?>" class="sort-link">Service <i class="fa-solid fa-sort"></i></a></th>
                    <th><a href="?sort=appointment_date&order=<?php echo $order === 'ASC' ? 'DESC' : 'ASC'; ?>" class="sort-link">Appt. Date <i class="fa-solid fa-sort"></i></a></th>
                    <th>Message</th>
                    <th><a href="?sort=created_at&order=<?php echo $order === 'ASC' ? 'DESC' : 'ASC'; ?>" class="sort-link">Booked On <i class="fa-solid fa-sort"></i></a></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($appointments)): ?>
                    <tr><td colspan="6" style="text-align: center; padding: 2rem;">No appointments found.</td></tr>
                <?php else: ?>
                    <?php foreach ($appointments as $row): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['patient_name']); ?></strong></td>
                            <td>
                                <div><i class="fa-solid fa-phone" style="font-size:0.8rem;"></i> <?php echo htmlspecialchars($row['phone']); ?></div>
                                <div style="font-size:0.9rem; color:#64748b;"><?php echo htmlspecialchars($row['email']); ?></div>
                            </td>
                            <td><span class="service-tag"><?php echo strtoupper(htmlspecialchars($row['service'])); ?></span></td>
                            <td class="date-cell"><?php echo date('M d, Y', strtotime($row['appointment_date'])); ?></td>
                            <td style="font-size:0.9rem; max-width: 250px;"><?php echo htmlspecialchars($row['message']); ?></td>
                            <td style="font-size:0.85rem; color:#94a3b8;"><?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
