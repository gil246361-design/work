<?php
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        renderView('register', ['title' => 'สมัครสมาชิก']);
        break;
    case 'POST':
        handleRegister();
        break;
}

function handleRegister(): void {
    $name = $_POST['name'] ?? '';
    $mail = $_POST['mail'] ?? '';
    $telno = $_POST['telno'] ?? ''; 
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        echo "รหัสผ่านไม่ตรงกัน!";
        return;
    }

    $conn = getConnection();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    
    $sql = "INSERT INTO users (name, mail, telno, password, role) VALUES (?, ?, ?, ?, 'member')";
    $stmt = $conn->prepare($sql);
    
    
    $stmt->bind_param("ssss", $name, $mail, $telno, $hashed_password);

    if ($stmt->execute()) {
        header("Location: /login");
        exit;
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}