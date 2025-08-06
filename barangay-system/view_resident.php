<?php
include 'includes/session.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: residents.php");
    exit();
}

$resident_id = $_GET['id'];
$resident = $conn->query("SELECT * FROM residents WHERE id = $resident_id")->fetch_assoc();

if (!$resident) {
    $_SESSION['error'] = 'Resident not found';
    header("Location: residents.php");
    exit();
}
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Resident Information</h4>
        <a href="residents.php" class="btn btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Full Name</th>
                        <td><?= htmlspecialchars($resident['last_name'].', '.$resident['first_name'].' '.$resident['middle_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td><?= htmlspecialchars($resident['address']) ?></td>
                    </tr>
                    <tr>
                        <th>Birthdate</th>
                        <td><?= $resident['birthdate'] ? date('F j, Y', strtotime($resident['birthdate'])) : 'N/A' ?></td>
                    </tr>
                    <tr>
                        <th>Contact Number</th>
                        <td><?= htmlspecialchars($resident['contact_number']) ?: 'N/A' ?></td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td><?= htmlspecialchars($resident['gender']) ?: 'N/A' ?></td>
                    </tr>
                    <tr>
                        <th>Civil Status</th>
                        <td><?= htmlspecialchars($resident['civil_status']) ?: 'N/A' ?></td>
                    </tr>
                    <tr>
                        <th>Occupation</th>
                        <td><?= htmlspecialchars($resident['occupation']) ?: 'N/A' ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="mb-3" style="width: 200px; height: 200px; background-color: #f0f0f0; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                        <span>Photo Placeholder</span>
                    </div>
                    <a href="edit_resident.php?id=<?= $resident['id'] ?>" class="btn btn-warning mt-2">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>