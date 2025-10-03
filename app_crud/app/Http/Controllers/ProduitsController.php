<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produits;

class ProduitsController extends Controller
{
    public function index(){
        $produit=Produits::all();
        return view('produits\index', compact('produit'));
    }
    public function create(){
        return view('produits\create');
    }
    public function store(Request $request){
        
        $data= $request->validate([
            'nom'=>'required',
            'prix'=>'required|decimal:0,4',
            'quantite'=>'required|numeric',
            'description'=>'nullable',
        ]);
        $newproduit=Produits::create($data);
        return redirect(route('produits.index'));
    }
    public function edit(Produits $produit){
        
        return view('produits\edit', ['produit'=>$produit]);
    }
    public function update(Produits $produit, Request $request){
        $data= $request->validate([
            'nom'=>'required',
            'prix'=>'required|decimal:0,4',
            'quantite'=>'required|numeric',
            'description'=>'nullable',
        ]);
        $produite->update($data);
        return redirect(route('produits.index'))->with('success','mise a jour reussi');
    }
    public function delete(Produits $produit){
        $produit->delete();
        return redirect(route('produits.index'))->with('success','suppression reussi');
    }
}
