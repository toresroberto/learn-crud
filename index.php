<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>my shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <script>src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"</script>

</head>
<body>

<div class="container my-5">
    <h2> list of clients</h2>
    <a class="btn btn-primary" href="/myshop/create.php"role="buton">new client</a>
    <br>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Adresse</th>
                <th>create At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $servername="localhost";
            $username="root";
            $password="";
            $database="myshop";

            // creation de la connexion a la base de donnée
            $connection = new mysqli($servername,$username,$password,$database);

            // controler si la connexion passe
            if ($connection->connect_error){
                die("connection failed:" . $connection ->connect_error);
            }
            // requête preparer
            $sql = "SELECT * FROM clients";
            $result = $connection->query($sql);
            
            if(!$result){
                die("invalid query:".$connection->error);
             }
            // read data of each row
            
            while($row = $result-> fetch_assoc()){
                echo"
                 <tr>
                <td>$row[id]</td>
                <td>$row[name]</td>
                <td>$row[email]</td>
                <td>$row[phone]</td>
                <td> $row[adresse]</td>
                <td>$row[created_at]</td>
                <td>
                    <a class='btn btn-primary btn-sm'href='/myshop/edit.php?id=$row[id]'>edit</a>
                    <a class='btn btn-primary btn-sm'href='/myshop/delete.php?id=$row[id]'>delete</a>
                </td>
            </tr>
            ";
            }
            
             ?>

           
        </tbody>
    </table>
</div>
</body>
</html>