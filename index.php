<?php
session_start();

/* =======================
   REDIRECTION SI DÉJÀ CONNECTÉ
   ======================= */
if (isset($_SESSION['id_user'])) {
    header('Location: espaceClient.php');
    exit();
}

/* =======================
   CONNEXION BASE DE DONNÉES
   ======================= */
$host = 'localhost';
$dbname = 'tecno_web';
$username = 'root';
$password = '';

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

/* =======================
   VARIABLES
   ======================= */
$error_message = '';
$email = '';

/* =======================
   TRAITEMENT DU FORMULAIRE DE CONNEXION
   ======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validation des données
    if (empty($email) || empty($password)) {
        $error_message = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Format d'email invalide.";
    } else {
        // Échapper l'email pour la requête
        $email_escaped = mysqli_real_escape_string($conn, $email);
        
        // Requête pour récupérer l'utilisateur
        $query = "SELECT id, nom, prenom, mot_de_passe FROM compte WHERE email = '$email_escaped'";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // Vérification du mot de passe
            if (password_verify($password, $user['mot_de_passe'])) {
                // Authentification réussie
                $_SESSION['id_user'] = $user['id'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['email'] = $email;
                
                // Fermer la connexion
                mysqli_close($conn);
                
                // Redirection vers l'espace client
                header('Location: espaceClient.php');
                exit();
            } else {
                // Mot de passe incorrect
                mysqli_close($conn);
                header('Location: error.php');
                exit();
            }
        } else {
            // Email non trouvé
            mysqli_close($conn);
            header('Location: error.php');
            exit();
        }
    }
}

// Fermer la connexion si elle est encore ouverte
if (isset($conn)) {
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librairie en Ligne - Accueil</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 40px 20px;
        }

        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        header p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        .main-content {
            display: flex;
            flex-wrap: wrap;
            padding: 40px;
            gap: 30px;
        }

        .section {
            flex: 1;
            min-width: 300px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .section:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .section h2 {
            color: #667eea;
            margin-bottom: 25px;
            font-size: 1.8em;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 0.95em;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        button {
            flex: 1;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #666;
        }

        .btn-secondary:hover {
            background: #d0d0d0;
        }

        .forgot-password {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }

        .forgot-password a {
            color: #667eea;
            text-decoration: none;
            font-size: 0.95em;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .forgot-password a:hover {
            color: #f5576c;
            text-decoration: underline;
        }

        .inscription-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .inscription-section p {
            color: #666;
            font-size: 1.1em;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .inscription-section a {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1em;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .inscription-section a:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(245, 87, 108, 0.4);
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #f5f5f5;
            color: #666;
            font-size: 0.9em;
        }

        .icon {
            font-size: 3em;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            header h1 {
                font-size: 1.8em;
            }

            .main-content {
                padding: 20px;
            }

            .section {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Bienvenue sur notre Librairie en Ligne</h1>
            <p>Découvrez des milliers de livres à portée de clic</p>
            <div style="margin-top: 20px;">
                <a href="about.php" style="color: white; text-decoration: none; font-weight: 600; display: inline-block; padding: 8px 15px; background: rgba(255,255,255,0.2); border-radius: 5px; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                    ℹ️ À Propos de Nous
                </a>
            </div>
        </header>

        <div class="main-content">
            <!-- Section Connexion -->
            <div class="section">
                <div class="icon">🔐</div>
                <h2>Identification</h2>
                
                <?php if ($error_message): ?>
                    <div class="error-message">
                        ⚠️ <?= htmlspecialchars($error_message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php">
                    <div class="form-group">
                        <label for="email">📧 Adresse Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="exemple@email.com"
                            required
                            value="<?= htmlspecialchars($email) ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">🔒 Mot de passe</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Votre mot de passe"
                            required
                        >
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-primary">
                            Connexion
                        </button>
                        <button type="reset" class="btn-secondary">
                            Effacer
                        </button>
                    </div>
                </form>

                <!-- Lien Mot de passe oublié -->
                <div class="forgot-password">
                    <a href="mot_de_passe_oublie.php">
                        🔑 Mot de passe oublié ?
                    </a>
                </div>
            </div>

            <!-- Section Inscription -->
            <div class="section inscription-section">
                <div class="icon">✨</div>
                <h2>Nouveau Client ?</h2>
                <p>
                    Vous n'avez pas encore de compte ?<br>
                    Rejoignez notre communauté de lecteurs passionnés !
                </p>
                <a href="nouveauClient.php">
                    Créer mon compte
                </a>
            </div>
        </div>

        <footer>
            © 2025 Librairie en Ligne - Saint Jérôme Douala | Tous droits réservés<br>
            <a href="about.php" style="color: #667eea; text-decoration: none; font-weight: 600;">À Propos</a> | 
            <a href="nouveauClient.php" style="color: #667eea; text-decoration: none; font-weight: 600;">Créer un compte</a>
        </footer>
    </div>
</body>
</html>