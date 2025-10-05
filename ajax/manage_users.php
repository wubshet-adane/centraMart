<?php
include_once '../includes/auth.php';
$auth = new Auth();

if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$db = new Database();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_users':
        $result = $db->conn->query("SELECT id, username, full_name, role, is_active, created_at FROM users ORDER BY created_at DESC");
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode(['success' => true, 'users' => $users]);
        break;
        
    case 'add_user':
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $full_name = trim($_POST['full_name']);
        $role = $_POST['role'];
        
        if ($auth->createUser($username, $password, $full_name, $role)) {
            echo json_encode(['success' => true, 'message' => 'User created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create user']);
        }
        break;
        
    case 'toggle_user':
        $user_id = intval($_POST['user_id']);
        $is_active = $_POST['is_active'] === 'true' ? 1 : 0;
        
        $stmt = $db->conn->prepare("UPDATE users SET is_active = ? WHERE id = ?");
        $stmt->bind_param("ii", $is_active, $user_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'User status updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update user status']);
        }
        break;
}
?>