<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div>
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
            <li>{{$error}}</li>
            @endforeach
        </ul>
        @endif
    </div>
    <form action="{{ route('produits.update',['produit'=>$produit]) }}" method="POST">
        @csrf
        @method('put')
    
        <div>
            <label for="pseudo">Nom</label><input type="text" name="nom" id="pseudo" value="{{$produit->nom}}"><br><br>
            <label for="pseud">Prix</label><input type="tel" name="prix" id="pseud" value="{{$produit->prix}}"><br><br>
            <label for="pseu">Quantite</label><input type="number." name="quantite" id="pseu" value="{{$produit->quantite}}"><br><br>
            <label for="pseudo">Descripton</label><input type="text" name="description" id="pseudo" value="{{$produit->description}}">
            <input type="submit">
        </div>
    </form>
</body>
</html>