<?php
include 'includes/session.php';
include 'includes/header.php';

// Pagination configuration
$results_per_page = 10; // Number of results per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); // Ensure page is at least 1
$start_from = ($page - 1) * $results_per_page;

// Get total number of residents
$total_residents = $conn->query("SELECT COUNT(id) AS total FROM residents")->fetch_assoc()['total'];
$total_pages = ceil($total_residents / $results_per_page);

// Get residents for current page
$residents = $conn->query("
    SELECT * FROM residents 
    ORDER BY last_name, first_name 
    LIMIT $start_from, $results_per_page
");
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
                    <?php if ($residents->num_rows > 0): ?>
                        <?php while($resident = $residents->fetch_assoc()): ?>
                        <tr>
                            <td><?= $resident['id'] ?></td>
                            <td><?= htmlspecialchars($resident['last_name'].', '.$resident['first_name']) ?></td>
                            <td><?= htmlspecialchars(strlen($resident['address']) > 30 ? substr($resident['address'], 0, 30).'...' : $resident['address']) ?></td>
                            <td><?= htmlspecialchars($resident['contact_number']) ?></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="view_resident.php?id=<?= $resident['id'] ?>" class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="edit_resident.php?id=<?= $resident['id'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No residents found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mt-3">
                <!-- Previous Button -->
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page-1 ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                
                <!-- Page Numbers -->
                <?php 
                // Show limited page numbers (e.g., 5 before and after current page)
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                
                // Always show first page
                if ($start_page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=1">1</a>
                    </li>
                    <?php if ($start_page > 2): ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php endif; 
                endif;
                
                // Show page range
                for ($i = $start_page; $i <= $end_page; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor;
                
                // Always show last page
                if ($end_page < $total_pages): ?>
                    <?php if ($end_page < $total_pages - 1): ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php endif; ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $total_pages ?>"><?= $total_pages ?></a>
                    </li>
                <?php endif; ?>
                
                <!-- Next Button -->
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page+1 ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>