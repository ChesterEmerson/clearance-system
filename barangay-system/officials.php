<?php
include 'includes/session.php';
include 'includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Barangay Officials</h5>
        <a href="add_official.php" class="btn btn-primary btn-sm">Add Official</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Position</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Term</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $officials = $conn->query("SELECT * FROM officials ORDER BY position_order");
                    while ($official = $officials->fetch_assoc()):
                        $term = date('M Y', strtotime($official['term_start'])).' - '.date('M Y', strtotime($official['term_end']));
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($official['position']); ?></td>
                            <td><?php echo htmlspecialchars($official['name']); ?></td>
                            <td><?php echo htmlspecialchars($official['contact']); ?></td>
                            <td><?php echo $term; ?></td>
                            <td>
                                <a href="edit_official.php?id=<?php echo $official['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>