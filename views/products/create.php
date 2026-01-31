<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Thêm Sản Phẩm Mới</h5>
            </div>
            <div class="card-body">
                <!-- Flash Messages -->
                <?php display_flash(); ?>

                <form method="POST" action="index.php?action=store" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Tên Sản Phẩm <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="name" 
                               name="name" 
                               placeholder="Nhập tên sản phẩm" 
                               required>
                        <small class="form-text text-muted">Tên sản phẩm không được để trống</small>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Giá (đ) <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control" 
                               id="price" 
                               name="price" 
                               step="1000"
                               min="0"
                               placeholder="0" 
                               required>
                        <small class="form-text text-muted">Giá phải là số dương</small>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Ảnh Sản Phẩm (Tùy Chọn)</label>
                        <input type="file" 
                               class="form-control" 
                               id="image" 
                               name="image" 
                               accept="image/jpeg,image/png,image/webp">
                        <small class="form-text text-muted">
                            Định dạng: JPG, JPEG, PNG, WEBP (Max: 2MB)
                        </small>
                        <div class="mt-2" id="imagePreview"></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            ✓ Thêm Sản Phẩm
                        </button>
                        <a href="index.php?action=list" class="btn btn-secondary">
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
