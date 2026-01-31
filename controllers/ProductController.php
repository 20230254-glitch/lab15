<?php
// Product Controller

class ProductController
{
    private $product;
    private $limit = 5; // Records per page

    public function __construct($db)
    {
        $this->product = new Product($db);
    }

    // List products with pagination
    public function index()
    {
        // Get current page
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        
        // Count total products
        $total = $this->product->countAll();
        
        // Calculate total pages
        $totalPages = ceil($total / $this->limit);
        
        // Validate page
        if ($page < 1) {
            $page = 1;
        } elseif ($page > $totalPages && $totalPages > 0) {
            $page = $totalPages;
        }
        
        // Calculate offset
        $offset = ($page - 1) * $this->limit;
        
        // Get products for current page
        $products = $this->product->getPage($this->limit, $offset);
        
        // Prepare pagination data
        $pagination = [
            'current' => $page,
            'total' => $totalPages,
            'records' => $total,
            'offset' => $offset,
            'limit' => $this->limit
        ];

        // Load view
        include __DIR__ . '/../views/products/index.php';
    }

    // Show single product
    public function show()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        
        if ($id === 0) {
            header('Location: index.php?action=list&page=' . $page);
            exit;
        }

        $product = $this->product->getById($id);
        
        if (!$product) {
            set_flash('error', 'Sản phẩm không tồn tại!', 'error');
            header('Location: index.php?action=list&page=' . $page);
            exit;
        }

        include __DIR__ . '/../views/products/show.php';
    }

    // Show create form
    public function create()
    {
        include __DIR__ . '/../views/products/create.php';
    }

    // Handle product creation
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=list');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $image = 'default.png';

        // Validation
        if (empty($name)) {
            set_flash('error', 'Tên sản phẩm không được để trống!', 'error');
            header('Location: index.php?action=create');
            exit;
        }

        if (empty($price) || !is_numeric($price) || $price < 0) {
            set_flash('error', 'Giá sản phẩm không hợp lệ!', 'error');
            header('Location: index.php?action=create');
            exit;
        }

        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->handleImageUpload($_FILES['image']);
            if ($uploadResult['success']) {
                $image = $uploadResult['filename'];
            } else {
                set_flash('error', $uploadResult['error'], 'error');
                header('Location: index.php?action=create');
                exit;
            }
        }

        // Create product
        if ($this->product->create($name, $price, $image)) {
            set_flash('success', 'Thêm sản phẩm thành công!', 'success');
        } else {
            set_flash('error', 'Thêm sản phẩm thất bại!', 'error');
        }

        header('Location: index.php?action=list');
        exit;
    }

    // Show edit form
    public function edit()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        
        if ($id === 0) {
            header('Location: index.php?action=list&page=' . $page);
            exit;
        }

        $product = $this->product->getById($id);
        
        if (!$product) {
            set_flash('error', 'Sản phẩm không tồn tại!', 'error');
            header('Location: index.php?action=list&page=' . $page);
            exit;
        }

        include __DIR__ . '/../views/products/edit.php';
    }

    // Handle product update
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=list');
            exit;
        }

        $id = (int)$_POST['id'];
        $name = trim($_POST['name'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;

        // Validation
        if (empty($name)) {
            set_flash('error', 'Tên sản phẩm không được để trống!', 'error');
            header('Location: index.php?action=edit&id=' . $id . '&page=' . $page);
            exit;
        }

        if (empty($price) || !is_numeric($price) || $price < 0) {
            set_flash('error', 'Giá sản phẩm không hợp lệ!', 'error');
            header('Location: index.php?action=edit&id=' . $id . '&page=' . $page);
            exit;
        }

        $product = $this->product->getById($id);
        if (!$product) {
            set_flash('error', 'Sản phẩm không tồn tại!', 'error');
            header('Location: index.php?action=list&page=' . $page);
            exit;
        }

        $newImage = null;

        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->handleImageUpload($_FILES['image']);
            if ($uploadResult['success']) {
                // Delete old image if not default
                if ($product['image'] !== 'default.png') {
                    $baseDir = dirname(dirname(__DIR__)); // c:\xampp\htdocs
                    $imagePath = $baseDir . '/lab14_product_manager/public/uploads/' . $product['image'];
                    if (file_exists($imagePath)) {
                        @unlink($imagePath);
                    }
                }
                $newImage = $uploadResult['filename'];
            } else {
                set_flash('error', $uploadResult['error'], 'error');
                header('Location: index.php?action=edit&id=' . $id . '&page=' . $page);
                exit;
            }
        }

        // Update product
        if ($newImage) {
            $this->product->update($id, $name, $price, $newImage);
        } else {
            $this->product->update($id, $name, $price);
        }

        set_flash('success', 'Cập nhật sản phẩm thành công!', 'success');
        header('Location: index.php?action=list&page=' . $page);
        exit;
    }

    // Handle product deletion
    public function delete()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

        if ($id === 0) {
            set_flash('error', 'ID sản phẩm không hợp lệ!', 'error');
            header('Location: index.php?action=list&page=' . $page);
            exit;
        }

        $product = $this->product->getById($id);
        if (!$product) {
            set_flash('error', 'Sản phẩm không tồn tại!', 'error');
            header('Location: index.php?action=list&page=' . $page);
            exit;
        }

        // Delete image if not default
        if ($product['image'] !== 'default.png') {
            $baseDir = dirname(dirname(__DIR__)); // c:\xampp\htdocs
            $imagePath = $baseDir . '/lab14_product_manager/public/uploads/' . $product['image'];
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
        }

        // Delete product
        if ($this->product->delete($id)) {
            set_flash('success', 'Xóa sản phẩm thành công!', 'success');
        } else {
            set_flash('error', 'Xóa sản phẩm thất bại!', 'error');
        }

        header('Location: index.php?action=list&page=' . $page);
        exit;
    }

    // Handle image upload
    private function handleImageUpload($file)
    {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        // Check file size
        if ($file['size'] > $maxSize) {
            return [
                'success' => false,
                'error' => 'Dung lượng file vượt quá 2MB!'
            ];
        }

        // Get file extension
        $filename = $file['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        // Check extension
        if (!in_array($ext, $allowed)) {
            return [
                'success' => false,
                'error' => 'Chỉ cho phép upload file: jpg, jpeg, png, webp!'
            ];
        }

        // Check MIME type
        $mimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);

        if (!in_array($mimeType, $mimeTypes)) {
            return [
                'success' => false,
                'error' => 'File không phải là ảnh hợp lệ!'
            ];
        }

        // Create upload directory if not exists
        $baseDir = dirname(dirname(__DIR__)); // c:\xampp\htdocs
        $uploadDir = $baseDir . '/lab14_product_manager/public/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate unique filename
        $newFilename = uniqid() . '.' . $ext;
        $uploadPath = $uploadDir . '/' . $newFilename;

        // Move file
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return [
                'success' => true,
                'filename' => $newFilename
            ];
        }

        return [
            'success' => false,
            'error' => 'Lỗi khi upload file!'
        ];
    }
}
