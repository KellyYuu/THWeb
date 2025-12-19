<?php
    require_once '../DAL/connect_database.php';

    function getTimeOrderById($id_user, $id_pitch) {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT COUNT(*) as order_count FROM orders WHERE user_id = ? AND football_pitch_id = ?");
        $stmt->bind_param('ii', $id_user, $id_pitch);
        $row = null;
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
        }
        $stmt->close();
        $conn->close();
        return $row;
    }

    function checkTimeOrderById($pitch_id, $start_time, $end_time) {
    $conn = getConnection();
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE football_pitch_id = ? AND (start_at < ? AND end_at > ?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param('iss', $pitch_id, $end_time, $start_time);
    if ($stmt->execute() === false) {
        die("Execute failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    if ($result === false) {
        die("Get result failed: " . $stmt->error);
    }

    $row = $result->fetch_assoc();
    $stmt->close();
    $conn->close();

    // Debug output
    echo "checkTimeOrderById - pitch_id: $pitch_id, start_time: $start_time, end_time: $end_time, count: " . $row['count'] . "<br>";

    return $row['count'];
    }


    function createNewOrderData($pitch_id, $user_id, $name, $phone, $deposit, $code, $start_time, $end_time, $total, $status, $email = null, $note = null, $created_at = null) {
    $conn = getConnection();
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Nếu created_at trống, lấy thời gian hiện tại
    if ($created_at === null) {
        $created_at = date('Y-m-d H:i:s');
    }

    $stmt = null;

    if ($code) {
        // Bỏ 'id' ở đầu chuỗi INSERT
        $stmt = $conn->prepare("INSERT INTO orders (name, phone, email, deposit, code, start_at, end_at, total, status, note, user_id, football_pitch_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        // Thay đổi bind_param tương ứng (bỏ 'i' đầu tiên cho biến $id)
        $stmt->bind_param('sssdsssdisiis', $name, $phone, $email, $deposit, $code, $start_time, $end_time, $total, $status, $note, $user_id, $pitch_id, $created_at);
    } else {
        // Bỏ 'id' ở đầu chuỗi INSERT
        $stmt = $conn->prepare("INSERT INTO orders (name, phone, email, deposit, start_at, end_at, total, status, note, user_id, football_pitch_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        // Thay đổi bind_param tương ứng (bỏ 'i' đầu tiên cho biến $id)
        $stmt->bind_param('sssdsssdissi', $name, $phone, $email, $deposit, $start_time, $end_time, $total, $status, $note, $user_id, $pitch_id, $created_at);
    }

    if ($stmt->execute() === false) {
        die("Lỗi thực thi SQL: " . $stmt->error); // Sẽ hiện lỗi cụ thể nếu thiếu cột hoặc sai kiểu dữ liệu
    }

    // Lấy ID vừa mới tạo tự động
    $new_id = $conn->insert_id;

    $stmt->close();
    $conn->close();

    return $new_id; // Trả về ID mới thay vì phải chạy thêm một câu SELECT để check
    }

    function getStatusOrderById($order_id) {
        $conn = getConnection();
        $result = $conn->query("SELECT status FROM orders WHERE order_id = $order_id");
        $row = $result->fetch_assoc();
        $conn->close();
        return $row["status"];
    }

    function getOrderById($order_id) {
        $conn = getConnection();
        $re = $conn->query("SELECT * FROM orders WHERE id = $order_id");
        $r = $re->fetch_assoc();
        $conn->close();
        return $r;
    }


    function getUnpaidOrders() {
        $conn = getConnection();
        $sql = "SELECT id, name, start_at, end_at, deposit, total, code, status, phone, email FROM orders WHERE status = 'unpaid'";
        $result = $conn->query($sql);
        $orders = array();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
        }
        $conn->close();
        return $orders;
    }

    function getAllOrders() {
        $conn = getConnection();
        $sql = "SELECT id, name, start_at, end_at, deposit, total, code, status, phone, email, football_pitch_id FROM orders";
        $result = $conn->query($sql);
        $orders = array();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
        }
        $conn->close();
        return $orders;
    }

    function updateOrderData($id,$name,$phone,$email,$start_at,$end_at,$deposit,$status, $total){
        $conn = getConnection();
        $sql = "UPDATE orders SET name = '$name',phone = '$phone', email = '$email', deposit = '$deposit', start_at = '$start_at', end_at = '$end_at', total = '$total', status = '$status' WHERE id = '$id'" ;
        $data = $conn->query($sql);
        if($data){
            return true;
        } else {
            echo "Error: " . $conn->error;
        }
        $conn->close();
        return false;
    }

    function removeOrderData($id){
        $conn = getConnection();
        $sql = "DELETE FROM orders WHERE id = '$id'";
        $data = $conn->query($sql);
        if($data){
            return true;
        }else {
            echo "Error: " . $conn->error;
        }
        $conn->close();
        return false;
    }

    function getOrdersByUserIdnn($userId)
    {
        $conn = getConnection();
        $sql = "SELECT id, name, start_at, end_at, deposit, total, code, status, phone, email, football_pitch_id 
                FROM orders 
                WHERE user_id = $userId";
        $result = $conn->query($sql);
        $orders = array();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
        }
        $conn->close();
        return $orders;
    }
    // Trong tệp DAL
 