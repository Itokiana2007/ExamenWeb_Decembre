<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'ajout</title>
</head>
<body>
    <h2>Formulaire d'ajout</h2>
    <form method="post" action="/traitementAjout">
  <p><label>Nom<br><input name="nom" required autofocus></label></p>
  <p><label>Prenom<br><input name="prenom" required autofocus></label></p>
  <p><label>Email<br><input name="email" required autofocus></label></p>
  <p><label>Promo<br><input name="promo" required autofocus></label></p>
  <button>Ajouter</button>
</body>
</html>