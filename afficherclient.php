<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styleform.css">
    <style>
table {
    width: 70%;
    margin: 20px auto;
    border-collapse: separate;
    border-spacing: 0;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    font-family: "Segoe UI", Arial, sans-serif;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* En-tête */
th {
    background-color: #1E90FF;
    color: white;
    padding: 12px;
    font-size: 16px;
    text-align: center;
    letter-spacing: 0.5px;
}

/* Cellules */
td {
    padding: 12px;
    font-size: 15px;
    background-color: #f0f8ff;
    border-bottom: 1px solid #d3e8ff;
}

/* Ligne survolée */
tr:hover td {
    background-color: #d9ecff;
}

/* Première colonne plus belle */
td:first-child, th:first-child {
    text-align: center;
}

/* Dernière ligne sans bord */
tr:last-child td {
    border-bottom: none;
}

    </style>

</head>
<body>
    
</body>
</html>
<?php
//connexion à la base de données
try
{
$db =new PDO('mysql:host=localhost;dbname=agencevoyage;charset=utf8',
'root', '');
}
catch (Exception $e)
{
die('Erreur : ' . $e->getMessage());
}

// On récupère tout le contenu de la table gestionclient
$sqlQuery = 'SELECT * FROM client';
$requete = $db->prepare($sqlQuery);
$requete->execute();
$res = $requete->fetchAll();
echo"<table border='1'>
<tr>
<th>cin</th>
<th>nom</th>
<th>prenom</th>
<th>age</th>
<th>genre</th>

</tr>";

foreach ($res as $et) {
echo '<tr><td>'.$et['cin'].'</td><td>'.$et['nom'].'</td><td>'.$et['prenom'].'</td><td>'.$et['age'].'</td><td>'.$et['genre'].'</td>'; 
echo '</tr>';
}
echo "</table>";

?>