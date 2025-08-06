<?php
include 'includes/session.php';
include 'includes/header.php';

// Pagination setup
$results_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);
$start_from = ($page - 1) * $results_per_page;

// Get total number of residents
$total_query = $conn->query("SELECT COUNT(id) AS total FROM residents");
$total_rows = $total_query->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $results_per_page);

// Get residents for current page
$query = $conn->query("SELECT * FROM residents ORDER BY last_name, first_name LIMIT $start_from, $results_per_page");
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Residents List</h4>
        <a href="add_resident.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Add New Resident
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Contact</th>
                        <th width="15%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($resident = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= $resident['id'] ?></td>
                        <td><?= htmlspecialchars($resident['last_name'].', '.$resident['first_name']) ?></td>
                        <td><?= htmlspecialchars($resident['address']) ?></td>
                        <td><?= htmlspecialchars($resident['contact_number']) ?></td>
                        <td>
                            <a href="view_resident.php?id=<?= $resident['id'] ?>" class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="edit_resident.php?id=<?= $resident['id'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete_resident.php?id=<?= $resident['id'] ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php if($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page-1 ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if($page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page+1 ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</div>

<?php include 'includes/footer.php'; ?>