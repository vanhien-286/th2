<?php
// index.php - Trang hiển thị danh sách feedback

require_once 'config.php';

// --- BẮT ĐẦU: XỬ LÝ CHỨC NĂNG THƯỞNG (XÓA) ---
// Xử lý yêu cầu XÓA (DELETE) nếu có
// Sử dụng phương thức POST để đảm bảo an toàn
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    
    try {
        $sql = "DELETE FROM feedback WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$delete_id]);
        
        // Chuyển hướng lại chính trang này để xóa yêu cầu POST (tránh lặp lại khi F5)
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        // Có thể hiển thị lỗi nếu muốn, nhưng đơn giản là bỏ qua
        // echo "Lỗi khi xóa: " . $e->getMessage();
    }
}
// --- KẾT THÚC: XỬ LÝ CHỨC NĂNG THƯỞNG (XÓA) ---


// --- BẮT ĐẦU: XỬ LÝ CHỨC NĂNG THƯỞNG (PHÂN TRANG) ---
$feedbacks_per_page = 5; // Số lượng feedback hiển thị trên mỗi trang

// Lấy tổng số feedback
try {
    $total_stmt = $pdo->query("SELECT COUNT(*) FROM feedback");
    $total_feedbacks = $total_stmt->fetchColumn();
} catch (PDOException $e) {
    $total_feedbacks = 0;
}

// Tính tổng số trang
$total_pages = ceil($total_feedbacks / $feedbacks_per_page);

// Xác định trang hiện tại, mặc định là trang 1
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
if ($page > $total_pages && $total_pages > 0) $page = $total_pages;

// Tính OFFSET cho câu lệnh SQL
$offset = ($page - 1) * $feedbacks_per_page;
// --- KẾT THÚC: XỬ LÝ CHỨC NĂNG THƯỞNG (PHÂN TRANG) ---


// Truy vấn CSDL để lấy feedback
// Sắp xếp theo created_at DESC (mới nhất lên đầu)
// Thêm LIMIT và OFFSET cho phân trang
try {
    $sql = "SELECT * FROM feedback ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    // Bắt buộc bind kiểu INT cho LIMIT và OFFSET
    $stmt->bindParam(':limit', $feedbacks_per_page, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $feedbacks = [];
    // Hiển thị lỗi CSDL nếu cần
    echo "Lỗi truy vấn: " . $e->getMessage();
}

// Nhúng phần header
require_once 'components/header.php';
?>

<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Danh sách Feedback</h1>

    <?php 
    // Kiểm tra nếu không có feedback nào
    if (empty($feedbacks)): 
    ?>
        <div class="bg-blue-100 border border-blue-300 text-blue-800 px-4 py-3 rounded-lg text-center">
            <p>Chưa có feedback nào được gửi. Hãy là người đầu tiên!</p>
            <a href="submit.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md font-medium hover:bg-blue-700 transition duration-300 mt-4">
                Gửi Feedback
            </a>
        </div>
    <?php 
    // Ngược lại, nếu có feedback thì hiển thị
    else: 
    ?>
        <div class="space-y-6">
            <?php 
            // Lặp qua từng feedback để hiển thị
            foreach ($feedbacks as $fb): 
            
                // =================================================================
                // YÊU CẦU CHỐNG SAO CHÉP (CONDITIONAL STYLING)
                // Kiểm tra nếu tiêu đề chứa từ "urgent" (không phân biệt hoa thường)
                // =================================================================
                $card_classes = 'bg-white shadow-lg rounded-lg p-6 transition duration-300 hover:shadow-xl'; // Class mặc định
                
                if (stripos($fb['title'], 'urgent') !== false) {
                    // Nếu chứa "urgent", thêm class để làm nổi bật
                    $card_classes = 'bg-yellow-50 border-2 border-red-500 shadow-lg rounded-lg p-6 transition duration-300 hover:shadow-xl ring-4 ring-red-200';
                }
            ?>
            
            <!-- Thẻ (card) chứa thông tin feedback -->
            <div class="<?php echo $card_classes; ?>">
                
                <!-- Header của card: Tiêu đề và Nút Xóa (Bonus) -->
                <div class="flex justify-between items-start mb-2">
                    <h2 class="text-2xl font-bold text-blue-700 break-words">
                        <?php echo htmlspecialchars($fb['title']); ?>
                    </h2>
                    
                    <!-- BẮT ĐẦU: NÚT XÓA (BONUS) -->
                    <!-- Bọc nút xóa trong 1 form nhỏ dùng POST -->
                    <form action="index.php" method="POST" class="ml-4 flex-shrink-0">
                        <input type="hidden" name="delete_id" value="<?php echo $fb['id']; ?>">
                        <button type="submit" class="text-gray-400 hover:text-red-600 transition duration-300" title="Xóa feedback này">
                            <!-- SVG Icon cho nút Xóa -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                    <!-- KẾT THÚC: NÚT XÓA (BONUS) -->
                </div>

                <!-- Nội dung feedback -->
                <!-- nl2br() để chuyển các ký tự xuống dòng (\n) thành thẻ <br> -->
                <p class="text-gray-700 mt-4 text-base break-words">
                    <?php echo nl2br(htmlspecialchars($fb['content'])); ?>
                </p>

                <hr class="my-4 border-gray-200">

                <!-- Thông tin người gửi (metadata) -->
                <div class="flex flex-wrap justify-between items-center text-sm text-gray-600">
                    <div>
                        <p class="font-semibold">
                            Gửi bởi: <?php echo htmlspecialchars($fb['name']); ?>
                            
                            <!-- 
                              YÊU CẦU CHỐNG SAO CHÉP (HIỂN THỊ MSSV)
                            -->
                            <span class="text-blue-600 font-mono">(<?php echo htmlspecialchars($fb['student_id']); ?>)</span>
                        </p>
                        <p class="text-gray-500">Email: <?php echo htmlspecialchars($fb['email']); ?></p>
                    </div>
                    <p class="text-gray-500 mt-2 md:mt-0">
                        <!-- Định dạng lại thời gian cho dễ đọc -->
                        Gửi lúc: <?php echo date('H:i \n\g\à\y d/m/Y', strtotime($fb['created_at'])); ?>
                    </p>
                </div>
            </div>

            <?php endforeach; // Kết thúc vòng lặp ?>
        </div>
    <?php endif; // Kết thúc kiểm tra if (empty($feedbacks)) ?>

    <!-- 
      BẮT ĐẦU: HIỂN THỊ PHÂN TRANG (BONUS)
    -->
    <?php if ($total_pages > 1): ?>
        <nav class="flex justify-center items-center space-x-2 mt-10" aria-label="Pagination">
            <!-- Nút Trang trước -->
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Trước
                </a>
            <?php endif; ?>

            <!-- Các nút số trang -->
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" 
                   class="relative inline-flex items-center px-4 py-2 border <?php echo ($i == $page) ? 'z-10 bg-blue-600 text-white border-blue-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'; ?> text-sm font-medium rounded-md">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <!-- Nút Trang sau -->
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Sau
                </a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
    <!-- KẾT THÚC: HIỂN THỊ PHÂN TRANG (BONUS) -->

</div>

<?php
// Nhúng phần footer
require_once 'components/footer.php';
?>
