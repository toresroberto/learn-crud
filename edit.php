<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "myshop";

$connection = new mysqli($servername, $username, $password, $database);

if ($connection->connect_error) {
    die("Échec de la connexion : " . $connection->connect_error);
}

$id = "";
$name = "";
$email = "";
$phone = "";
$adresse = "";

$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
        header("Location: /myshop/index.php");
        exit;
    }
    $id = $_GET["id"];

    $sql = "SELECT * FROM clients WHERE id=?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultat = $stmt->get_result();
    $row = $resultat->fetch_assoc(); 

    if (!$row) {
        header("Location: /myshop/index.php");
        exit;
    }

    $id = $row["id"];
    $name = $row["name"];
    $email = $row["email"];
    $phone = $row["phone"];
    $adresse = $row["adresse"];
} else {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $adresse = $_POST["adresse"];

    do {
        if (empty($id) || empty($name) || empty($email) || empty($phone) || empty($adresse)) {
            $errorMessage = "Tous les champs sont obligatoires.";
            break;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMessage = "Adresse e-mail invalide.";
            break;
        }

        $sql = "UPDATE clients SET name=?, email=?, phone=?, adresse=? WHERE id=?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("ssssi", $name, $email, $phone, $adresse, $id);
        $resultat = $stmt->execute();

        if (!$resultat) {
            $errorMessage = "Erreur lors de la mise à jour : " . $stmt->error;
            break;
        }  

        $successMessage = "Table mise à jour.";
        header("Location: /myshop/index.php");
        exit;

    } while (true);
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
    <h2>Modifier les information du client</h2>
    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong><?= $errorMessage ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <form method="post" action="">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Nom</label>
            <div class="col-sm-6">
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>">
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-6">
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Téléphone</label>
            <div class="col-sm-6">
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>">
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Adresse</label>
            <div class="col-sm-6">
                <input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($adresse) ?>">
            </div>
         <div class="row mb-3">
            <label class="col-sm-3 col-form-label">created_at</label>
            <div class="col-sm-6">
                <input type="date" name="reate_at" class="form-control" value="<?= htmlspecialchars($reate_at) ?>">
            </div>    
        </div>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>