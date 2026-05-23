<?php
include("connexion.php");

/* AJOUT COLIS */

if(isset($_POST['ajouter'])){

    $numero = $_POST['numero_suivi'];
    $client = $_POST['client'];
    $telephone = $_POST['telephone'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];

    $sql = "INSERT INTO colis(numero_suivi, client, telephone, description, statut)
            VALUES('$numero','$client','$telephone','$description','$statut')";

    mysqli_query($conn, $sql);
}


/* RECHERCHE */

$recherche = "";

if(isset($_GET['recherche'])){
    $recherche = $_GET['recherche'];

    $sql = "SELECT * FROM colis 
            WHERE numero_suivi LIKE '%$recherche%'
            OR telephone LIKE '%$recherche%'";
}else{
    $sql = "SELECT * FROM colis";
}

$resultat = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Suivi de Colis</title>

    <style>
        body{
            font-family: Arial;
            margin: 20px;
        }

        form{
            margin-bottom: 20px;
        }

        input, textarea, select{
            width: 300px;
            padding: 8px;
            margin: 5px;
        }

        button{
            padding: 10px 20px;
            background: blue;
            color: white;
            border: none;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td{
            border: 1px solid black;
        }

        th, td{
            padding: 10px;
            text-align: center;
        }
    </style>
</head>

<body>

<h2>Ajout de Colis</h2>

<form method="POST">

    <input type="text" name="numero_suivi" placeholder="Numéro de suivi" required><br>

    <input type="text" name="client" placeholder="Nom du client" required><br>

    <input type="text" name="telephone" placeholder="Téléphone" required><br>

    <textarea name="description" placeholder="Description"></textarea><br>

    <select name="statut">
        <option>En attente</option>
        <option>En cours</option>
        <option>Livré</option>
    </select><br>

    <button type="submit" name="ajouter">Ajouter</button>

</form>

<hr>

<h2>Recherche de Colis</h2>

<form method="GET">

    <input type="text" name="recherche" placeholder="Numéro ou téléphone">

    <button type="submit">Rechercher</button>

</form>

<hr>

<h2>Liste des Colis</h2>

<table>

    <tr>
        <th>Numéro Suivi</th>
        <th>Client</th>
        <th>Téléphone</th>
        <th>Description</th>
        <th>Statut</th>
    </tr>

<?php
while($row = mysqli_fetch_assoc($resultat)){
?>

<tr>
    <td><?php echo $row['numero_suivi']; ?></td>
    <td><?php echo $row['client']; ?></td>
    <td><?php echo $row['telephone']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['statut']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>
