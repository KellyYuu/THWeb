<?php
require_once __DIR__ . '/../BLL/pitchSearchService.php';
$service = new PitchSearchService();
$emptyPitches = $service->getAllPitches();

$service = new PitchSearchService();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pitchId = $_POST['pitchId'];
    $_SESSION['selectedPitch'] = $pitchId;
    header('Location: pitchDetail.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="css/home.css?v= <?php echo time(); ?>">
</head>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Features Section</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
        }

        .features-section {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 50px 20px;
            text-align: center;
            background-color: #ffffff;
            border-top: 1px solid #e0e0e0;
            border-bottom: 1px solid #e0e0e0;
        }

        .feature-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 300px;
            padding: 0 30px;
        }

        .feature-item .icon {
            font-size: 50px;
            color: #000000;
            margin-bottom: 20px;
        }

        .feature-item h3 {
            font-size: 1.5em;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .feature-item p {
            font-size: 1em;
            color: #666;
            line-height: 1.5;
        }

        .feature-divider {
            width: 1px;
            height: 150px;
            background-color: #e0e0e0;
            margin: 0 40px;
        }

        @media (max-width: 768px) {
            .features-section {
                flex-direction: column;
                align-items: center;
            }
            .feature-divider {
                width: 80%;
                height: 1px;
                margin: 40px 0;
            }
        }
    </style>
</head>
<body>

<section class="features-section">
    <div class="feature-item">
        <div class="icon">
            <i class="fas fa-map-marker-alt"></i>
        </div>
        <h3>Tìm kiếm vị trí sân</h3>
        <p>Dữ liệu sân đấu dồi dào, liên tục cập nhật, giúp bạn dễ dàng tìm kiếm theo khu vực mong muốn</p>
    </div>
    <div class="feature-divider"></div>
    <div class="feature-item">
        <div class="icon">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <h3>Đặt lịch online</h3>
        <p>Không cần đến trực tiếp, không cần gọi điện đặt lịch, bạn hoàn toàn có thể đặt sân ở bất kì đâu có internet</p>
    </div>
    <div class="feature-divider"></div>
    <div class="feature-item">
        <div class="icon">
            <i class="fas fa-running"></i>
        </div>
        <h3>Tìm đội, bắt cặp đấu</h3>
        <p>Tìm kiếm, giao lưu các đội thi đấu thể thao, kết nối, xây dựng cộng đồng thể thao sôi nổi, mạnh mẽ</p>
    </div>
</section>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banner Website</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* CSS cho banner */
        .banner {
            background-image: url('https://via.placeholder.com/1920x500.png?text=Soccer+Field+Background');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 50px 20px;
        }

        .banner-content {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            gap: 50px;
        }

        .banner-left {
            flex: 1;
            display: flex;
            justify-content: flex-end;
        }

        .banner-left img {
            max-width: 100%;
            height: auto;
        }

        .banner-right {
            flex: 1;
            text-align: left;
        }

        .banner-right h1 {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .banner-right p {
            font-size: 1.2em;
            line-height: 1.5;
        }

        .app-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .app-buttons img {
            height: 40px; /* Điều chỉnh kích thước các nút app store */
        }

        @media (max-width: 992px) {
            .banner-content {
                flex-direction: column;
                text-align: center;
            }
            .banner-left {
                justify-content: center;
            }
            .banner-right {
                text-align: center;
            }
            .app-buttons {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<section class="banner">
    <div class="banner-content">
        <div class="banner-left">
            <img src="https://png.pngtree.com/thumb_back/fh260/background/20230525/pngtree-green-field-inside-football-stadium-in-silhouette-under-sky-image_2628209.jpg" alt="Hi5port App">
        </div>
        <div class="banner-right">
            <h1>Hi5port - Ứng dụng đặt sân tập thể thao hàng đầu tại Việt Nam.</h1>
            <p>Mang đến trải nghiệm đặt sân trực tuyến thuận tiện và linh hoạt cho người chơi.</p>
            <div class="app-buttons">
                <a href="#"><img src="https://st.download.com.vn/data/image/2022/08/02/Google-Play-Store-anh-lon.jpg" alt="Download on the App Store"></a>
                <a href="#"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRtosYJJHPgUNF3i63UtU9h6jK2tKnnhx5ZgQ&s" alt="Get it on Google Play"></a>
            </div>
        </div>
    </div>
</section>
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

        .header_pitchManage {
            background-color: #28a745;
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header_content h2 {
            margin: 0;
            font-size: 2.5em;
            font-weight: bold;
        }

        .services-section {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 20px;
            background-color: #f4f7f6;
            gap: 30px;
        }

        .service-item {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            max-width: 350px;
            transition: transform 0.3s ease;
        }

        .service-item:hover {
            transform: translateY(-5px);
        }

        .service-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }

        .service-icon .fa-chart-line {
            color: #9b59b6; /* Màu tím */
        }

        .service-icon .fa-box-open {
            color: #f1c40f; /* Màu vàng cam */
        }

        .service-icon .fa-calendar-check {
            color: #3498db; /* Màu xanh dương */
        }

        .service-item h3 {
            font-size: 1.5em;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }

        .service-item p {
            font-size: 1em;
            color: #666;
            line-height: 1.6;
        }

        @media (max-width: 992px) {
            .services-section {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>

<body>
    <header class="header_pitchManage">
        <div class="header_content">
            <h2>Đặt lịch</h2>
        </div>
    </header>

    <section class="services-section">
        <div class="service-item">
            <div class="service-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3>Xem Tình Trạng Sân</h3>
            <p>Giúp chủ sân xem được sân nào giờ nào còn trống hay đã được đặt. Chủ sân có thể xem được đơn nào chưa thanh toán, đã thanh toán hay còn đang sử dụng dịch vụ ở sân. Ngoài ra có thể xem được khách nào là khách lẻ, khách nào cố định.</p>
        </div>
        <div class="service-item">
            <div class="service-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <h3>Bán Dịch Vụ</h3>
            <p>Tính năng bán hàng của phần mềm quản lý ALOBO cho phép chủ sân dễ dàng bán các dịch vụ như nước uống, vợt, bóng, cầu, đồ ăn,... một cách nhanh chóng và hiệu quả. Giúp theo dõi doanh thu từ việc bán dịch vụ.</p>
        </div>
        <div class="service-item">
            <div class="service-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3>Quản Lý Lịch Đặt</h3>
            <p>ALOBO cung cấp đầy đủ tính năng quản lý và tạo lịch đặt theo ngày, linh hoạt, cố định theo tháng. Đồng thời bạn có thể theo dõi và duyệt đơn đặt lịch từ khách hàng, giúp bạn tổ chức công việc một cách thuận tiện và dễ dàng.</p>
        </div>
    </section>

    </body>
</html>
</body>
</html>
<body>
    <header class="header_pitchManage">
        <div class="header_content">
            <h2>Sân đặt </h2>
        </div>
    </header>
   <style>
/* CSS cho phần danh sách sân bóng */
.container {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.pitch-list {
    display: flex; /* Sử dụng Flexbox để các item nằm ngang */
    gap: 30px; /* Tạo khoảng cách giữa các item */
    flex-wrap: wrap; /* Cho phép các item xuống hàng nếu màn hình hẹp */
    justify-content: center; /* Căn giữa các item */
}

.pitch-card {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    width: calc(50% - 15px); /* Đặt chiều rộng cho 2 item trên một hàng */
}

.pitch-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

.pitch-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
}

.card-content {
    padding: 20px;
}

.card-content h3 {
    margin-top: 0;
    font-size: 1.5em;
    color: #333;
}

.card-content p {
    margin: 5px 0;
    color: #555;
    line-height: 1.5;
}

.card-content strong {
    color: #000;
}

.card-footer {
    padding: 0 20px 20px;
}

.pitch-card button {
    width: 100%;
    padding: 12px 0;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 1em;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.pitch-card button:hover {
    background-color: #218838;
}

.no-pitch-message {
    text-align: center;
    font-size: 1.2em;
    color: #666;
    margin-top: 50px;
}
</style>

<div class="container">
    <div class="pitch-list">
        <?php if (!empty($emptyPitches)) : ?>
            <?php foreach ($emptyPitches as $pitch) : ?>
                <div class="pitch-card">
                    <img src="<?php echo $service->getImg($pitch->id); ?>" alt="Sân bóng">
                    <div class="card-content">
                        <h3><?php echo $pitch->name; ?></h3>
                        <p><strong>Thời gian mở:</strong> <?php echo $pitch->start_time . ' - ' . $pitch->end_time; ?></p>
                        <p><strong>Giá 1 giờ:</strong> <?php echo number_format($pitch->price_per_hour, 0, ',', '.') . ' VND'; ?></p>
                        <p><strong>Giá giờ cao điểm:</strong> <?php echo number_format($pitch->price_per_peak_hour, 0, ',', '.') . ' VND'; ?></p>
                    </div>
                    <div class="card-footer">
                        <form method="post">
                            <input type="hidden" name="pitchId" value="<?php echo $pitch->id ?>">
                            <button type="submit">Đặt sân</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="no-pitch-message">Không có sân bóng nào được tìm thấy.</p>
        <?php endif; ?>
    </div>
</div>
</body>

</html>