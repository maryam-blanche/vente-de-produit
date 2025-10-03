<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam, enim. Necessitatibus accusantium,
         soluta maxime praesentium quos
         quaerat molestias qui quae velit repellat, quo laborum sunt dolorem. Obcaecati nemo quo officiis.</p>
         <div>
            @if (session()->has('success'))
            <div>{{session('success')}}</div>
            @endif
         </div>
         <table border="2">
            <tr>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantite</th>
                <th>Description</th>
                <th>Edition</th>
                <th>Supprimer</th>
            </tr>
            @foreach($produit as $produit)
            <tr>
                
                <td>{{$produit->nom}}</td>
                <td>{{$produit->prix}}</td>
                <td>{{$produit->quantite}}</td>
                <td>{{$produit->description}}</td>
                <td><a href="{{route('produits.edit',['produit'=>$produit])}}">Edit</a></td>
                <td>
                    <form action="{{ route('produits.delete', ['produit'=>$produit]) }}" method="POST">
                        @csrf 
                        @method('delete')
                        <input type="submit" value="supprimer">
                    </form></td>
                
            </tr>
            @endforeach 
         </table>
         <button><a href="{{ route('produits.create') }}">Retour</a></button>
</body>
</html>