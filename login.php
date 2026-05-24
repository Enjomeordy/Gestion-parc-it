<?php
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
    } elseif ($_SESSION['role'] == 'it') {
        header('Location: ' . BASE_URL . '/it/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . '/employe/dashboard.php');
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs';
    } else {
        // Rechercher l'utilisateur par email
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        // Vérifier le mot de passe
        if ($user && password_verify($password, $user['password'])) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            // Redirection selon le rôle
            if ($user['role'] == 'admin') {
                header('Location: ' . BASE_URL . '/admin/dashboard.php');
            } elseif ($user['role'] == 'it') {
                header('Location: ' . BASE_URL . '/it/dashboard.php');
            } else {
                header('Location: ' . BASE_URL . '/employe/dashboard.php');
            }
            exit();
        } else {
            $error = 'Email ou mot de passe incorrect';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Parc IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-card h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .login-card h2 i {
            color: #667eea;
            margin-right: 10px;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: bold;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .demo-accounts {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2><i class='bx bxs-server'></i> Gestion Parc IT</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger">
                <i class='bx bx-error-circle'></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">
                    <i class='bx bx-envelope'></i> Email
                </label>
                <input type="email" name="email" class="form-control" required 
                       placeholder="exemple@entreprise.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">
                    <i class='bx bx-lock'></i> Mot de passe
                </label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-login w-100">
                <i class='bx bx-log-in'></i> Se connecter
            </button>
        </form>
        
        <div class="demo-accounts">
            <p class="text-center mb-2"><strong>Comptes de démonstration :</strong></p>
            <div class="row small">
                <div class="col-md-12 mb-1">
                    <i class='bx bx-user-circle' style="color: #667eea;"></i> 
                    <strong>Admin:</strong> admin@entreprise.com / <span class="text-muted">admin123</span>
                </div>
                <div class="col-md-12 mb-1">
                    <i class='bx bx-user-circle' style="color: #f093fb;"></i> 
                    <strong>IT:</strong> it@entreprise.com / <span class="text-muted">it123</span>
                </div>
                <div class="col-md-12">
                    <i class='bx bx-user-circle' style="color: #4facfe;"></i> 
                    <strong>Employé:</strong> employe@entreprise.com / <span class="text-muted">employe123</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>