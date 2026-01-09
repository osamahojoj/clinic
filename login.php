<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clinic Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1629909613654-28e377c37b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
            background-size: cover; height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);
            padding: 40px; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%; max-width: 400px; border: none;
        }
        .btn-primary { background: #2c3e50; border: none; border-radius: 12px; padding: 12px; transition: 0.3s; }
        .btn-primary:hover { background: #34495e; transform: translateY(-2px); }
        .form-control { border-radius: 12px; border: 1px solid #dee2e6; padding: 12px; }
    </style>
</head>
<body>
<div class="login-card text-center">
    <h2 class="fw-bold mb-4" style="color: #2c3e50;">Medical Portal</h2>
    <form action="checklogin.php" method="POST">
        <div class="mb-3 text-start">
            <label class="form-label small fw-bold text-secondary">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter name" required>
        </div>
        <div class="mb-4 text-start">
            <label class="form-label small fw-bold text-secondary">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Sign In</button>
    </form>
</div>
</body>
</html>