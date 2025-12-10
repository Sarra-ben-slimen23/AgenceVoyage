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


$sqlQuery = 'SELECT * FROM voyage';
$requete = $db->prepare($sqlQuery);
$requete->execute();
$res = $requete->fetchAll();

echo "<table border='1'>
<tr>
<th>id_voyage</th>
<th>destination</th>
<th>date_depart</th>
<th>heure_depart</th>
<th>date_retour</th>
<th>heure_retour</th>
<th>prix</th>
</tr>";
foreach ($res as $et) {
echo "<tr>";
echo ' <td> '.$et['id_voyage'].'</td><td>'.$et['destination'].'</td><td>'.$et['date_depart'].'</td><td>'.$et['heure_depart'].'</td><td>'.$et['date_retour'].'</td><td>'.$et['heure_retour'].'</td><td>'.$et['prix'].'</td>'; 
echo "</tr>";
}
echo "</table>";

?>