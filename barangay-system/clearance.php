<?php
include 'includes/session.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resident_id = $conn->real_escape_string($_POST['resident_id']);
    $purpose = $conn->real_escape_string($_POST['purpose']);
    $remarks = $conn->real_escape_string($_POST['remarks']);
    $issued_by = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("INSERT INTO clearances (resident_id, purpose, date_issued, remarks, issued_by) 
                          VALUES (?, ?, CURDATE(), ?, ?)");
    $stmt->bind_param("issi", $resident_id, $purpose, $remarks, $issued_by);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Clearance issued successfully';
    } else {
        $_SESSION['error'] = 'Error issuing clearance: '.$conn->error;
    }
    header("Location: clearance.php");
    exit();
}
?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Issue New Clearance</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="resident_id" class="form-label">Resident</label>
                        <select class="form-select" id="resident_id" name="resident_id" required>
                            <option value="">Select Resident</option>
                            <?php
                            $residents = $conn->query("SELECT id, first_name, last_name FROM residents ORDER BY last_name");
                            while ($resident = $residents->fetch_assoc()):
                            ?>
                                <option value="<?php echo $resident['id']; ?>">
                                    <?php echo htmlspecialchars($resident['last_name'].', '.$resident['first_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="purpose" class="form-label">Purpose</label>
                        <input type="text" class="form-control" id="purpose" name="purpose" required>
                    </div>
                    <div class="mb-3">
                        <label for="remarks" class="form-label">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Issue Clearance</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Recent Clearances</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Resident</th>
                                <th>Purpose</th>
                                <th>Date Issued</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $clearances = $conn->query("SELECT c.*, r.first_name, r.last_name 
                                                      FROM clearances c 
                                                      JOIN residents r ON c.resident_id = r.id 
                                                      ORDER BY c.date_issued DESC 
                                                      LIMIT 10");
                            while ($row = $clearances->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['last_name'].', '.$row['first_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['date_issued'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>