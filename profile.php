<?php
$users = [
    1001 => [
        "username" => "jhoan",
        "role" => "user",
        "email" => "jhoan@ctf.local"
    ],
    1002 => [
        "username" => "alex",
        "role" => "user",
        "email" => "alex@ctf.local"
    ],
    0 => [
        "username" => "admin",
        "role" => "admin",
        "email" => "admin@ctf.local",
        "flag" => "CTF{dGhpcyBzaW1wbGUgaWRvcgo=}"
    ]
];

$id = $_GET['id'] ?? 1001;

if (!isset($users[$id])) {
    die("User not found");
}

$user = $users[$id];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background-color: #000;
            color: #e6edf3;
            font-family: "Segoe UI", Tahoma, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .profile-card {
            background: rgba(0, 0, 0, 0.8);
            border: 1px solid rgba(0, 255, 0, 0.35);
            border-radius: 14px;
            padding: 30px 35px;
            width: 420px;
            box-shadow: 0 0 30px rgba(0, 255, 0, 0.15);
        }

        .profile-title {
            font-size: 22px;
            margin-bottom: 20px;
            color: #00ff00;
            font-weight: 600;
        }

        .profile-item {
            margin-bottom: 12px;
            font-size: 15px;
        }

        .label {
            color: #9ca3af;
            display: inline-block;
            width: 90px;
        }

        .value {
            color: #e6edf3;
            font-family: monospace;
        }

        .admin-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 12px;
            margin-left: 5px;
            background: rgba(255, 0, 0, 0.15);
            color: #ff5555;
            border: 1px solid rgba(255, 85, 85, 0.4);
        }

        .flag {
            margin-top: 18px;
            padding: 12px;
            background: rgba(0, 0, 0, 0.6);
            border: 1px dashed rgba(0, 255, 0, 0.5);
            font-family: monospace;
            color: #00ff00;
            font-size: 14px;
            word-break: break-all;
        }
    </style>
</head>
<body>

<div class="profile-card">
    <div class="profile-title">👤 User Profile</div>

    <div class="profile-item">
        <span class="label">Username:</span>
        <span class="value"><?= htmlspecialchars($user['username']) ?></span>
        <?php if ($user['role'] === 'admin'): ?>
            <span class="admin-badge">ADMIN</span>
        <?php endif; ?>
    </div>

    <div class="profile-item">
        <span class="label">Email:</span>
        <span class="value"><?= htmlspecialchars($user['email']) ?></span>
    </div>

    <div class="profile-item">
        <span class="label">Role:</span>
        <span class="value"><?= htmlspecialchars($user['role']) ?></span>
    </div>
<?php if (isset($user['flag'])): ?>
    <div class="flag">
        <?= htmlspecialchars($user['flag']) ?>
    </div>
<?php endif; ?>

   
</div>

</body>
</html>

