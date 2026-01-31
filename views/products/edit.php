<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Chỉnh Sửa Sản Phẩm</h5>
            </div>
            <div class="card-body">
                <!-- Flash Messages -->
                <?php display_flash(); ?>

                <form method="POST" action="index.php?action=update" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo (int)$product['id']; ?>">
                    <input type="hidden" name="page" value="<?php echo isset($_GET['page']) ? (int)$_GET['page'] : 1; ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Tên Sản Phẩm <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="name" 
                               name="name" 
                               value="<?php echo htmlspecialchars($product['name']); ?>" 
                               placeholder="Nhập tên sản phẩm" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Giá (đ) <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control" 
                               id="price" 
                               name="price" 
                               step="1000"
                               min="0"
                               value="<?php echo (float)$product['price']; ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Ảnh Sản Phẩm (Tùy Chọn)</label>
                        
                        <!-- Current Image -->
                        <div class="mb-2">
                            <p class="small text-muted"><strong>Ảnh hiện tại:</strong></p>
                            <img src="<?php echo htmlspecialchars($product['image'] === 'default.png' ? 'assets/images/default.png' : 'public/uploads/' . $product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 class="img-thumbnail" 
                                 style="max-width: 200px;">
                            <?php if ($product['image'] !== 'default.png'): ?>
                                <p class="small text-muted mt-1">
                                    <em>Nếu bạn chọn ảnh mới, ảnh cũ sẽ bị xóa</em>
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- File Input -->
                        <input type="file" 
                               class="form-control" 
                               id="image" 
                               name="image" 
                               accept="image/jpeg,image/png,image/webp">
                        <small class="form-text text-muted">
                            Định dạng: JPG, JPEG, PNG, WEBP (Max: 2MB)
                        </small>
                        
                        <!-- Preview -->
                        <div class="mt-2" id="imagePreview"></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            ✓ Cập Nhật
                        </button>
                        <a href="index.php?action=list&page=<?php echo isset($_GET['page']) ? (int)$_GET['page'] : 1; ?>" class="btn btn-secondary">
                            ✕ Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px;">';
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
