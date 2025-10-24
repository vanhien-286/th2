<?php
// submit.php - Trang gửi feedback

require_once 'config.php';

// =================================================================
// YÊU CẦU CÁ NHÂN HÓA BẮT BUỘC
// THAY ĐỔI GIÁ TRỊ NÀY THÀNH MÃ SỐ SINH VIÊN CỦA BẠN
// =================================================================
$my_student_id = '23CNTT001'; // <-- THAY MSSV CỦA BẠN VÀO ĐÂY

// Khởi tạo mảng lỗi và các biến dữ liệu
$errors = [];
$title = '';
$content = '';
$name = '';
$email = '';

// Xử lý khi người dùng gửi form (phương thức POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form và làm sạch (trim)
    $title    = trim($_POST['title'] ?? '');
    $content  = trim($_POST['content'] ?? '');
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $student_id = trim($_POST['student_id'] ?? ''); // Lấy MSSV từ trường ẩn

    // 1. Validate dữ liệu
    if (empty($title)) {
        $errors['title'] = 'Tiêu đề không được để trống.';
    }
    if (empty($content)) {
        $errors['content'] = 'Nội dung không được để trống.';
    }
    if (empty($name)) {
        $errors['name'] = 'Tên không được để trống.';
    }
    if (empty($email)) {
        $errors['email'] = 'Email không được để trống.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Kiểm tra định dạng email
        $errors['email'] = 'Định dạng email không hợp lệ.';
    }
    if (empty($student_id) || $student_id !== $my_student_id) {
        // Kiểm tra xem trường ẩn có bị thay đổi không
        $errors['student_id'] = 'Lỗi xác thực mã sinh viên. Vui lòng tải lại trang.';
    }

    // 2. Nếu không có lỗi (mảng $errors rỗng)
    if (empty($errors)) {
        try {
            // 3. Chuẩn bị câu lệnh SQL (Sử dụng Prepared Statements để chống SQL Injection)
            $sql = "INSERT INTO feedback (title, content, name, email, student_id) VALUES (?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            
            // 4. Thực thi câu lệnh với dữ liệu đã được validate
            $stmt->execute([$title, $content, $name, $email, $student_id]);
            
            // 5. Chuyển hướng về trang index.php sau khi thêm thành công
            header('Location: index.php');
            exit; // Dừng script ngay sau khi chuyển hướng

        } catch (PDOException $e) {
            // Xử lý lỗi nếu không thể thêm vào CSDL
            $errors['db'] = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
        }
    }
}

// Nhúng phần header
require_once 'components/header.php';
?>

<!-- Form gửi feedback -->
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Gửi Feedback</h1>

    <?php 
    // Hiển thị lỗi CSDL (nếu có)
    if (!empty($errors['db'])): 
    ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md mb-4" role="alert">
            <strong class="font-bold">Lỗi!</strong>
            <span class="block sm:inline"><?php echo htmlspecialchars($errors['db']); ?></span>
        </div>
    <?php endif; ?>

    <form action="submit.php" method="POST" novalidate>
        <!-- Trường Tiêu đề -->
        <div class="mb-4">
            <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Tiêu đề:</label>
            <input type="text" id="title" name="title" 
                   class="w-full px-3 py-2 border <?php echo !empty($errors['title']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="<?php echo htmlspecialchars($title); ?>" required>
            <?php 
            // Hiển thị lỗi validate của trường Tiêu đề
            if (!empty($errors['title'])): 
            ?>
                <p class="text-red-500 text-xs mt-1"><?php echo $errors['title']; ?></p>
            <?php endif; ?>
        </div>

        <!-- Trường Nội dung -->
        <div class="mb-4">
            <label for="content" class="block text-gray-700 text-sm font-bold mb-2">Nội dung:</label>
            <textarea id="content" name="content" rows="5"
                      class="w-full px-3 py-2 border <?php echo !empty($errors['content']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                      required><?php echo htmlspecialchars($content); ?></textarea>
            <?php 
            // Hiển thị lỗi validate của trường Nội dung
            if (!empty($errors['content'])): 
            ?>
                <p class="text-red-500 text-xs mt-1"><?php echo $errors['content']; ?></p>
            <?php endif; ?>
        </div>

        <!-- Trường Tên người gửi -->
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Tên của bạn:</label>
            <input type="text" id="name" name="name"
                   class="w-full px-3 py-2 border <?php echo !empty($errors['name']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="<?php echo htmlspecialchars($name); ?>" required>
            <?php 
            // Hiển thị lỗi validate của trường Tên
            if (!empty($errors['name'])): 
            ?>
                <p class="text-red-500 text-xs mt-1"><?php echo $errors['name']; ?></p>
            <?php endif; ?>
        </div>

        <!-- Trường Email -->
        <div class="mb-6">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
            <input type="email" id="email" name="email"
                   class="w-full px-3 py-2 border <?php echo !empty($errors['email']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="<?php echo htmlspecialchars($email); ?>" required>
            <?php 
            // Hiển thị lỗi validate của trường Email
            if (!empty($errors['email'])): 
            ?>
                <p class="text-red-500 text-xs mt-1"><?php echo $errors['email']; ?></p>
            <?php endif; ?>
        </div>

        <!-- 
          Trường ẩn (hidden input)
          Đây là yêu cầu chống sao chép, lưu trữ MSSV.
          Giá trị được lấy từ biến $my_student_id ở đầu file.
        -->
        <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($my_student_id); ?>">

        <!-- Nút Gửi -->
        <div>
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition duration-300">
                Gửi Feedback
            </button>
        </div>
    </form>
</div>

<?php
// Nhúng phần footer
require_once 'components/footer.php';
?>
