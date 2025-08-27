<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "myshop";

// Connexion à la base de données
$connection = new mysqli($servername, $username, $password, $database);

// Initialisation des variables
$name = "";
$email = "";
$phone = "";
$adresse = "";

$errorMessage = "";
$successMessage = "";

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"] ?? '';
    $email = $_POST["email"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $adresse = $_POST["adresse"] ?? '';

    do {
        // Vérification des champs vides
        if (empty($name) || empty($email) || empty($phone) || empty($adresse)) {
            $errorMessage = "Tous les champs sont obligatoires.";
            break;
        }

        // Requête d'insertion
        $sql = "INSERT INTO clients (name, email, phone, adresse) 
                VALUES ('$name', '$email', '$phone', '$adresse')";

        $result = $connection->query($sql);

        if (!$result) {
            $errorMessage = "Erreur lors de l'ajout : " . $connection->error;
            break;
        }

        // Réinitialiser les champs
        $name = $email = $phone = $adresse = "";

        $successMessage = "Client ajouté avec succès !";

        // Redirection
        header("Location: /myshop/index.php");
        exit;

    } while (false);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>My Shop - Nouveau Client</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Nouveau Client</h2>

    <!-- Affichage des messages d'erreur -->
    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong><?= $errorMessage ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Formulaire -->
    <form method="post" action="">
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Nom</label>
            <div class="col-sm-6">
                <input type="text" name="name" class="form-control" value="<?= $name ?>">
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-6">
                <input type="email" name="email" class="form-control" value="<?= $email ?>">
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Téléphone</label>
            <div class="col-sm-6">
                <input type="text" name="phone" class="form-control" value="<?= $phone ?>">
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Adresse</label>
            <div class="col-sm-6">
                <input type="text" name="adresse" class="form-control" value="<?= $adresse ?>">
            </div>
        </div>

        <!-- Message de succès -->
        <?php if (!empty($successMessage)): ?>
            <div class="row mb-3">
                <div class="offset-sm-3 col-sm-6">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong><?= $successMessage ?></strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Boutons -->
        <div class="row mb-3">
            <div class="offset-sm-3 col-sm-3 d-grid">
                <button type="submit" class="btn btn-primary">Envoyer</button>
            </div>
            <div class="col-sm-3 d-grid">
                <button type="reset" class="btn btn-danger">Réinitialiser</button>
            </div>
        </div>
    </form>
</div>

<!-- Scripts Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
