<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="mb-4">
    <div class="row align-items-center">
        <div class="col">
            <h1 class="h3">Danh Sách Sản Phẩm</h1>
        </div>
        <div class="col-auto">
            <a href="index.php?action=create" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Thêm Sản Phẩm
            </a>
        </div>
    </div>
</div>

<!-- Flash Messages -->
<?php display_flash(); ?>

<!-- Pagination Info -->
<div class="alert alert-info">
    <strong>Trang <?php echo $pagination['current']; ?>/<?php echo $pagination['total']; ?></strong> – 
    Tổng <strong><?php echo $pagination['records']; ?></strong> bản ghi
</div>

<!-- Products Table -->
<?php if (!empty($products)): ?>
    <div class="table-responsive mb-4">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th style="width: 5%">ID</th>
                    <th style="width: 15%">Ảnh</th>
                    <th style="width: 35%">Tên Sản Phẩm</th>
                    <th style="width: 15%">Giá</th>
                    <th style="width: 15%">Ngày Tạo</th>
                    <th style="width: 15%" class="text-center">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo (int)$product['id']; ?></td>
                        <td>
                            <img src="<?php echo htmlspecialchars($product['image'] === 'default.png' ? 'assets/images/default.png' : 'public/uploads/' . $product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 class="img-thumbnail" 
                                 style="max-width: 80px; height: 80px; object-fit: cover;">
                        </td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td class="fw-bold text-success"><?php echo number_format((float)$product['price'], 0, ',', '.'); ?> đ</td>
                        <td><?php echo date('d/m/Y H:i', strtotime($product['created_at'])); ?></td>
                        <td class="text-center">
                            <a href="index.php?action=show&id=<?php echo (int)$product['id']; ?>&page=<?php echo $pagination['current']; ?>" 
                               class="btn btn-sm btn-info" title="Xem chi tiết">
                                👁️ Xem
                            </a>
                            <a href="index.php?action=edit&id=<?php echo (int)$product['id']; ?>&page=<?php echo $pagination['current']; ?>" 
                               class="btn btn-sm btn-warning" title="Chỉnh sửa">
                                ✏️ Sửa
                            </a>
                            <a href="javascript:void(0);" 
                               onclick="confirmDelete(<?php echo (int)$product['id']; ?>, <?php echo $pagination['current']; ?>)" 
                               class="btn btn-sm btn-danger" title="Xóa">
                                🗑️ Xóa
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-warning text-center">
        <strong>Không có sản phẩm nào!</strong><br>
        <a href="index.php?action=create" class="btn btn-primary mt-2">Thêm sản phẩm mới</a>
    </div>
<?php endif; ?>

<!-- Pagination -->
<nav aria-label="Page navigation" class="d-flex justify-content-center">
    <ul class="pagination">
        <!-- First Page -->
        <li class="page-item <?php echo $pagination['current'] <= 1 ? 'disabled' : ''; ?>">
            <a class="page-link" href="index.php?action=list&page=1">First</a>
        </li>

        <!-- Previous Page -->
        <li class="page-item <?php echo $pagination['current'] <= 1 ? 'disabled' : ''; ?>">
            <a class="page-link" href="index.php?action=list&page=<?php echo $pagination['current'] - 1; ?>">Prev</a>
        </li>

        <!-- Page Numbers -->
        <?php
        $start = max(1, $pagination['current'] - 2);
        $end = min($pagination['total'], $pagination['current'] + 2);
        
        if ($start > 1) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        
        for ($i = $start; $i <= $end; $i++):
        ?>
            <li class="page-item <?php echo $i === $pagination['current'] ? 'active' : ''; ?>">
                <a class="page-link" href="index.php?action=list&page=<?php echo $i; ?>">
                    <?php echo $i; ?>
                </a>
            </li>
        <?php endfor;
        
        if ($end < $pagination['total']) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        ?>

        <!-- Next Page -->
        <li class="page-item <?php echo $pagination['current'] >= $pagination['total'] ? 'disabled' : ''; ?>">
            <a class="page-link" href="index.php?action=list&page=<?php echo $pagination['current'] + 1; ?>">Next</a>
        </li>

        <!-- Last Page -->
        <li class="page-item <?php echo $pagination['current'] >= $pagination['total'] ? 'disabled' : ''; ?>">
            <a class="page-link" href="index.php?action=list&page=<?php echo $pagination['total']; ?>">Last</a>
        </li>
    </ul>
</nav>

<script>
function confirmDelete(id, page) {
    if (confirm('Bạn chắc chắn muốn xóa sản phẩm này?')) {
        window.location.href = 'index.php?action=delete&id=' + id + '&page=' + page;
    }
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
