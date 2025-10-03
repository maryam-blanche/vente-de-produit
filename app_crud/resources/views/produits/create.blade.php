<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('asset\css\formulaire.css')}}">
    
</head>
<body>
    
    <div >
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
            <li>{{$error}}</li>
            @endforeach
        </ul>
        @endif
    </div>
    <form action="{{route('produits.store')}}" method="POST">
        @csrf
    
        <div class="formulaire">
            <label for="pseudo">Nom :</label><input type="text" name="nom" id="pseudo" placeholder="Entrez votre nom"><br><br>
            <label for="pseud">Prix :</label><input type="tel" name="prix" id="pseudo" placeholder="Entrez le prix"><br><br>
            <label for="pseu">Quantite :</label><input type="number." name="quantite" id="pseudo" placeholder="Entrez la quantite"><br><br>
            <label for="pseudo">Descripton :</label><input type="text" name="description" id="pseudo" placeholder="Description"><br><br><br>
            <input type="submit" id="bouton">
        </div>
    </form>
</body>
</html>