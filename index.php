<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="request.php" method="POST" enctype="multipart/form-data">
        <div>
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" value="Dupont">
        </div>
        <div>
            <label for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" value="Jean">
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="jean.dupont@laposte.net">
        </div>
        <div>
            <label for="genre">Genre</label><br>
            <input type="radio" name="genre" value="F"> F
            <input type="radio" name="genre" value="M"> M
        </div>
        <div>
            <label for="loisirs">Loisirs</label><br>
            <input type="checkbox" name="loisirs[]" value="Tennis"> Tennis
            <input type="checkbox" name="loisirs[]" value="Kickboxing"> Kickboxing
            <input type="checkbox" name="loisirs[]" value="Saut en parachute"> Saut en parachute
            <input type="checkbox" name="loisirs[]" value="Jardinage"> Jardinage
            <input type="checkbox" name="loisirs[]" value="Football"> Football
            <input type="checkbox" name="loisirs[]" value="Pêche"> Pêche
            <input type="checkbox" name="loisirs[]" value="Crochet"> Crochet
        </div>
        <div>
            <label for="statut">Statut professionnel</label>
            <select name="statut" id="statut">
                <option value="etudiant">Etudiant</option>
                <option value="actif">Actif</option>
                <option value="retraite">Retraité</option>
            </select>
        </div>
        <div>
            <label for="carte_identite">Carte d'identité</label>
            <input type="file" name="carte_identite" id="carte_identite">
        </div>
        <div>
            <button>Enregistrer les informations</button>
        </div>
    </form>
</body>

</html>