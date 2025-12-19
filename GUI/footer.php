<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
        }

        .main-footer {
            background-color: #2e7d32;
            color: white;
            padding: 50px 20px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            gap: 30px;
        }

        .footer-column {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .footer-column p, .footer-column h4, .footer-column a {
            color: white;
            text-decoration: none;
            margin: 0;
            padding: 5px 0;
        }

        .footer-column a:hover {
            text-decoration: underline;
        }

        .footer-column h4 {
            font-size: 1.1em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .footer-column p {
            font-size: 0.9em;
            line-height: 1.5;
        }

        .alobo-logo {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .alobo-logo img {
            height: 50px;
            margin-bottom: 10px;
        }

        .contact-button {
            background-color: transparent;
            border: 1px solid white;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        .contact-button:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .footer-column {
                align-items: center;
                margin-bottom: 30px;
            }
            .alobo-logo {
                align-items: center;
            }
        }
    </style>
</head>

<body>
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-column">
                <p>Phần mềm đặt lịch và quản lý dành cho Sân thể thao: cầu lông, bóng đá, tennis...</p>
                <div class="alobo-logo">
                    <img src="path/to/alobo-logo.png" alt="ALOBO Logo">
                    <h4>Phần mềm Đặt lịch và Quản lý sân thể thao</h4>
                </div>
                <a href="#" class="contact-button">Liên hệ ngay</a>
            </div>
            <div class="footer-column">
                <h4>Phần mềm quản lý và đặt lịch dành cho sân cầu lông</h4>
                <h4>Phần mềm quản lý và đặt lịch dành cho sân tennis</h4>
                <h4>Phần mềm quản lý và đặt lịch dành cho sân Pickleball</h4>
                <h4>Phần mềm quản lý và đặt lịch dành cho sân bóng đá</h4>
                <p>Hotline CSKH: 0967 379 003</p>
                <p>Hotline hỗ trợ kỹ thuật: 0918 109 405</p>
                <p>Hotline khiếu nại: 0984 090432</p>
            </div>
            <div class="footer-column">
                <h4>ALOBO là gì?</h4>
                <a href="#">Về chúng tôi</a>
                <a href="#">Câu hỏi thường gặp</a>
                <a href="#">Chính sách bảo mật</a>
                <a href="#">Điều khoản sử dụng</a>
                <a href="#">Hướng dẫn sử dụng</a>
            </div>
        </div>
    </footer>
</body>
</html>