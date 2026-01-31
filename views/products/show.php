<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Chi Tiết Sản Phẩm</h5>
            </div>
            <div class="card-body">
                <!-- Flash Messages -->
                <?php display_flash(); ?>

                <div class="text-center mb-4">
                    <img src="<?php echo htmlspecialchars($product['image'] === 'default.png' ? 'assets/images/default.png' : 'public/uploads/' . $product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="img-fluid" 
                         style="max-width: 400px; max-height: 400px; object-fit: cover;">
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <p class="text-muted"><strong>ID:</strong></p>
                    </div>
                    <div class="col-md-8">
                        <p><?php echo (int)$product['id']; ?></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <p class="text-muted"><strong>Tên Sản Phẩm:</strong></p>
                    </div>
                    <div class="col-md-8">
                        <p><?php echo htmlspecialchars($product['name']); ?></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <p class="text-muted"><strong>Giá:</strong></p>
                    </div>
                    <div class="col-md-8">
                        <p class="fw-bold text-success"><?php echo number_format((float)$product['price'], 0, ',', '.'); ?> đ</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <p class="text-muted"><strong>Ngày Tạo:</strong></p>
                    </div>
                    <div class="col-md-8">
                        <p><?php echo date('d/m/Y H:i', strtotime($product['created_at'])); ?></p>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="index.php?action=edit&id=<?php echo (int)$product['id']; ?>&page=<?php echo isset($_GET['page']) ? (int)$_GET['page'] : 1; ?>" 
                       class="btn btn-warning">
                        ✏️ Chỉnh Sửa
                    </a>
                    <a href="javascript:void(0);" 
                       onclick="confirmDelete(<?php echo (int)$product['id']; ?>, <?php echo isset($_GET['page']) ? (int)$_GET['page'] : 1; ?>)" 
                       class="btn btn-danger">
                        🗑️ Xóa
                    </a>
                    <a href="index.php?action=list&page=<?php echo isset($_GET['page']) ? (int)$_GET['page'] : 1; ?>" 
                       class="btn btn-secondary">
                        ← Quay Lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, page) {
    if (confirm('Bạn chắc chắn muốn xóa sản phẩm này?')) {
        window.location.href = 'index.php?action=delete&id=' + id + '&page=' + page;
    }
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
