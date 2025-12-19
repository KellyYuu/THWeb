<?php
require_once __DIR__ . '/../BLL/pitchSearchService.php';
$service = new PitchSearchService();

$value = isset( $_SESSION['something'])? $_SESSION['something']:"";
$mess = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['pitchId'])){
        $pitchId = $_POST['pitchId'];
        $_SESSION['selectedPitch'] = $pitchId;
        header('Location: pitchDetail.php');
        exit();
    }
}
?>
<?php
    if($_SERVER['REQUEST_METHOD']== 'POST'){
    if(isset($_POST['search'])){
        $name = trim($_POST['search-bar']);
        if(!empty($name)){
            $_SESSION['something'] = $name;
            $emptyPitches = $service-> getPitchByName($name);
            $value = $name;
        }else{
            $mess = "Vui lòng nhập tên sân bóng!";
            unset($_SESSION['something']);
            $value = "";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm Kiếm Sân Bóng</title>
    <link rel="stylesheet" href="css/pitchSearch.css?v=<?php echo time(); ?>">
</head>

<body>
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
            margin: 0;
            padding: 0;
        }

        .search-banner {
            background-image: url('path/to/your/background-image.jpg');
            background-size: cover;
            background-position: center;
            padding: 80px 20px;
            color: white;
            text-align: center;
            position: relative;
        }

        .search-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Lớp phủ mờ */
            z-index: 1;
        }

        .search-content {
            position: relative;
            z-index: 2;
        }

        .search-content h1 {
            font-size: 2.5em;
            font-weight: bold;
            margin: 0 0 10px;
        }

        .search-content p {
            font-size: 1.1em;
            font-weight: 300;
            margin: 0 0 30px;
        }

        .search-form {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: white;
            border-radius: 5px;
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .search-form input,
        .search-form select {
            border: none;
            padding: 15px;
            font-size: 1em;
            outline: none;
            flex: 1;
        }

        .search-form button {
            background-color: #ffc107;
            border: none;
            padding: 15px 30px;
            color: #333;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .search-form button:hover {
            background-color: #e0a800;
        }

        .rating {
            color: #ffc107;
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        .star {
            margin: 0 2px;
        }
    </style>
</head>

<body>
    <div class="search-banner">
        <div class="search-content">
            <div class="rating">
                <i class="fas fa-star star"></i>
                <i class="fas fa-star star"></i>
                <i class="fas fa-star star"></i>
            </div>
            <h1>HỆ THỐNG HỖ TRỢ TÌM KIẾM SÂN BÃI NHANH</h1>
            <p>Dữ liệu được Datsan247 cập nhật thường xuyên giúp cho người dùng tìm được sân một cách nhanh nhất</p>
            
        </div>
    </div>
</body>
</html>
    <header class="header_pitchManage">
        <div class="header_content">
            <h2>Tìm kiếm sân bóng</h2>
        </div>
    </header>
    <div class="form-search">
        <form action="" method="post">
            <input type="text" id="search-bar" name="search-bar" placeholder="Tìm kiếm sân bóng..."
                <?php echo 'value="' .$value . '"'; ?>>
            <button type="submit" id="search" name="search">Tìm kiếm</button>
        </form>
    </div>
    <div class="container">
        <?php if (!empty($emptyPitches)) : ?>
        <?php foreach ($emptyPitches as $pitch) : ?>
        <div class="info_pitch">
            <img src="<?php echo $service->getImg($pitch->id); ?>" alt="hình anh">
            <div class="info_show">
                <p class="title_name">Tên sân bóng: </p>
                <p><?php echo $pitch->name; ?></p>
                <p class="title_name">Thời gian mở: </p>
                <p><?php echo $pitch->start_time .' - '.$pitch->end_time; ?></p>
                <p class="title_name">Giá 1 giờ: </p>
                <p><?php echo $pitch->price_per_hour . " VND"; ?></p>
                <p class="title_name">Giá giờ cao điểm:</p>
                <p><?php echo $pitch->price_per_peak_hour . " VND"; ?></p>
                <div class="button-container">
                    <form method="post">
                        <input type="hidden" name="pitchId" value="<?php echo $pitch->id ?>">
                        <button type="submit">Đặt sân</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php else : ?>
        <h3 align="center"><?php echo $mess; ?></h3>
        <?php endif; ?>
    </div>
</body>

</html>