<?php
require_once 'functions.php';
$departments = get_departments();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Départements</title>
   <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Liste des départements</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Numéro</th>
            <th>Département</th>
            <th>Manager actuel</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($departments as $row) { ?>
        <tr>
            <td><?= $row['dept_no'] ?></td>
            <td>
                <a href="employes.php?dept=<?= $row['dept_no'] ?>">
                    <?= $row['dept_name'] ?>
                </a>
            </td>
            <td><?= $row['first_name'] . ' ' . $row['last_name'] ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>