<?php
// components/header.php - Phần đầu trang HTML
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Feedback</title>
    <!-- Tải Tailwind CSS từ CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Thêm một số style nhỏ để nhất quán */
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen">
    <!-- Header chung của trang -->
    <header class="bg-white shadow-md">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-blue-600">
                Hệ thống Feedback
            </a>
            <div>
                <a href="index.php" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md font-medium">
                    Xem Feedback
                </a>
                <a href="submit.php" class="bg-blue-600 text-white px-4 py-2 rounded-md font-medium hover:bg-blue-700 transition duration-300">
                    Gửi Feedback Mới
                </a>
            </div>
        </nav>
    </header>

    <!-- Bắt đầu phần nội dung chính -->
    <main class="container mx-auto px-6 py-8">
