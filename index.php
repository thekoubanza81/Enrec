<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <title>Enregistrement</title>
</head>
<body>
    <div class="alert alert-info">
        <h1>Memorial</h1>
        
    <hr>
        <p> 
            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Repellat nesciunt eveniet fuga molestiae itaque nulla corrupti error voluptates vero, ab harum esse ex, laudantium, aperiam a totam iste sequi! Repellendus.
        </p>
    </div>
    <div class>

    </div>
    <div>
        <form action="connect.php" method="post">
    <label for="">Nom</label>
    <input type="text" name="Nom" placeholder="Nom" class="form-control" >
     <label for="">Prenom</label>
    <input type="text" name="Prenom" placeholder="Prenom"  placeholder="Nom" class="form-control">
     <label for="">Sexe</label>
     <select name="Sexe" id="">
        <option value="Masculin">Masculin</option>
        <option value="Feminin">Feminin</option>
     </select>
     <br>
     <label for="">Date de Naissance</label>
        <input type="Date" name="DateNaiss"  placeholder="Date de Naissance" class="form-control">
        <label for="">Lieu de Naissance</label>
        <input type="text" name="LieuNaiss" placeholder="Lieu de Naissance" class="form-control">
        <label for="">Nationalité</label>
        <input type="text" name="Nationalite"  placeholder="Nationalité" class="form-control">
    <br>
     <input type="submit" name="validation" value="Valider">
</form>
    </div>
</body>
</html>