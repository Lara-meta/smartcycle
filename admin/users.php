<?php 
    $pageTitle = "User Management";

    require_once '../includes/session.php';
    requireRole('admin');
    require_once '../includes/db.php';

    $search = $_GET['search'] ?? '';
    $filterBy = $_GET['filter'] ??'UserID';

    $allowdFilters =[ 
        'UserID', 
        'Name', 
        'Email',
        'Role', 
        'Status'
    ];
    if (!in_array($filterBy, $allowdFilters,true)) {
        $filterBy = 'UserID';
    }

    $query = "SELECT * FROM user";
    if ($search !== '') {
        $query .= " WHERE `$filterBy` LIKE :search";
    }

    $stmt = $conn->prepare($query);
    if ($search !== '') {
        $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
    }
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(isset($_POST['action'])){
        $userId = $_POST['user_id'] ?? null;
    
        if($userId !== null){
            if($_POST['action'] === 'suspend'){
                $updateStmt = $conn->prepare("UPDATE user SET Status = 'Suspended' WHERE UserID = :userId");
                $updateStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
                $updateStmt->execute();
            } elseif($_POST['action'] === 'activate'){
                $updateStmt = $conn->prepare("UPDATE user SET Status = 'Active' WHERE UserID = :userId");
                $updateStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
                $updateStmt->execute();
            }
        }

        header("Location: /smartcycle/admin/users.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/admin.css"/>
</head>
<body>
    <div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>
        <main class="sc-main">
            <h1>User Management</h1>
            <form method="GET" class="sc-search-bar">
                <select name="filter">
                    <option value="UserID" <?php echo $filterBy === 'UserID' ? 'selected' : ''; ?>>User ID</option>
                    <option value="Name" <?php echo $filterBy === 'Name' ? 'selected' : ''; ?>>Name</option>
                    <option value="Email" <?php echo $filterBy === 'Email' ? 'selected' : ''; ?>>Email</option>
                    <option value="Role" <?php echo $filterBy === 'Role' ? 'selected' : ''; ?>>Role</option>
                    <option value="Status" <?php echo $filterBy === 'Status' ? 'selected' : ''; ?>>Status</option>
                </select>
                <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>
            <div class="sc-table-scroll">
                <table class="sc-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <?php
                                $status = $user['Status'] ?? 'Active';
                                $nextAction = ($status === 'Active') ? 'suspend' : 'activate';
                                $btnLabel   = ($status === 'Active') ? 'Suspend' : 'Activate';
                                $btnClass   = ($status === 'Active') ? 'sc-btn-suspend' : 'sc-btn-activate';
                            ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['UserID']); ?></td>
                            <td><?php echo htmlspecialchars($user['Name']); ?></td>
                            <td><?php echo htmlspecialchars($user['Email']); ?></td>
                            <td><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $user['Role']))); ?></td>
                            <td><?php echo htmlspecialchars($status); ?></td>
                            <td class="sc-table-actions">
                                <a class="sc-btn-edit" href="/smartcycle/admin/edit_user.php?id=<?php echo $user['UserID']; ?>">Edit</a>
                                <form method="POST" action="/smartcycle/admin/users.php">
                                    <input type="hidden" name="action" value="<?php echo $nextAction; ?>">
                                    <input type="hidden" name="user_id" value="<?php echo $user['UserID']; ?>">
                                    <button type="submit" class="<?php echo $btnClass; ?>"><?php echo $btnLabel; ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5">No users found.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="sc-create-btn-wrapper">
                <a class="sc-btn-create" href="../register.php">Create a new account</a>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
    </div>
    <script src="../js/main.js"></script>
</body>
</html>