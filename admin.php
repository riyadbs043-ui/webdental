<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);



include "config.php";


$sql = "SELECT * FROM rendez_vous ORDER BY date_rdv DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin RDV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">
        <h2>📅 Rendez-vous Admin</h2>
       
    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Liste des rendez-vous
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                         <th>Id</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Heure</th>
                    </tr>
                </thead>

                <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['id_rdv']; ?></td>
                        <td><?= $row['nom']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td><?= $row['phon']; ?></td>
                        <td><?= $row['service']; ?></td>
                        <td><?= $row['date_rdv']; ?></td>
                        <td><?= $row['heure_rdv']; ?></td>
                    </tr>
                    <td>

                <?php } ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>