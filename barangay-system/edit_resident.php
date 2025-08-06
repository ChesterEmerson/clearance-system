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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $middle_name = $conn->real_escape_string($_POST['middle_name']);
    $address = $conn->real_escape_string($_POST['address']);
    $birthdate = $conn->real_escape_string($_POST['birthdate']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $civil_status = $conn->real_escape_string($_POST['civil_status']);
    $occupation = $conn->real_escape_string($_POST['occupation']);

    $stmt = $conn->prepare("UPDATE residents SET first_name=?, last_name=?, middle_name=?, address=?, birthdate=?, contact_number=?, gender=?, civil_status=?, occupation=? WHERE id=?");
    $stmt->bind_param("sssssssssi", $first_name, $last_name, $middle_name, $address, $birthdate, $contact, $gender, $civil_status, $occupation, $resident_id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Resident updated successfully';
        header("Location: residents.php");
        exit();
    } else {
        $_SESSION['error'] = 'Error updating resident: ' . $conn->error;
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Edit Resident</h4>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($resident['first_name']) ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($resident['last_name']) ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($resident['middle_name']) ?>">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" required><?= htmlspecialchars($resident['address']) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Birthdate</label>
                        <input type="date" name="birthdate" class="form-control" value="<?= $resident['birthdate'] ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($resident['contact_number']) ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="Male" <?= ($resident['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($resident['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= ($resident['gender'] == 'Other') ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Civil Status</label>
                        <select name="civil_status" class="form-select">
                            <option value="Single" <?= ($resident['civil_status'] == 'Single') ? 'selected' : '' ?>>Single</option>
                            <option value="Married" <?= ($resident['civil_status'] == 'Married') ? 'selected' : '' ?>>Married</option>
                            <option value="Widowed" <?= ($resident['civil_status'] == 'Widowed') ? 'selected' : '' ?>>Widowed</option>
                            <option value="Separated" <?= ($resident['civil_status'] == 'Separated') ? 'selected' : '' ?>>Separated</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Occupation</label>
                <input type="text" name="occupation" class="form-control" value="<?= htmlspecialchars($resident['occupation']) ?>">
            </div>

            <div class="d-flex justify-content-between">
                <a href="residents.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Resident</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>