<?php
include 'includes/session.php';
include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-12">
        <h2>Dashboard</h2>
        <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Quick Stats</h5>
            </div>
            <div class="card-body">
                <?php
                $residents = $conn->query("SELECT COUNT(*) as total FROM residents")->fetch_assoc();
                $clearances = $conn->query("SELECT COUNT(*) as total FROM clearances WHERE DATE(date_issued) = CURDATE()")->fetch_assoc();
                ?>
                <div class="row">
                    <div class="col-6">
                        <div class="stat-card">
                            <h6>Total Residents</h6>
                            <h3><?php echo $residents['total']; ?></h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <h6>Today's Clearances</h6>
                            <h3><?php echo $clearances['total']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Recent Activities</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <?php
                    $activities = $conn->query("SELECT c.*, r.first_name, r.last_name 
                                              FROM clearances c 
                                              JOIN residents r ON c.resident_id = r.id 
                                              ORDER BY c.date_issued DESC 
                                              LIMIT 5");
                    while ($row = $activities->fetch_assoc()):
                    ?>
                        <li class="list-group-item">
                            <?php echo htmlspecialchars($row['first_name'].' '.$row['last_name']); ?> - 
                            <?php echo htmlspecialchars($row['purpose']); ?>
                            <span class="badge bg-secondary float-end"><?php echo date('M d, Y', strtotime($row['date_issued'])); ?></span>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>