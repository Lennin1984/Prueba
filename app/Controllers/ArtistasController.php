<?php

namespace App\Controllers;
//* estamos hhaciendo uso del archivo ArtistasModel.php
use App\Models\ArtistasModel;

class ArtistasController extends BaseController
{
    public function index(): string
    {
        //* Intanciamos la clase AutoresModel para crear los objetos
        $artista= new ArtistasModel();
        //* Utilizamos el método para seleccionar los datos
        //* para eso hacemos un array
        //* select from artistas
        $datos['datos']= $artista->findAll();
        //* artistas es una página web, la primera página que ve el usuario
        return view('artistas', $datos);
    }
    public function agregarArtistas()
    {
        $artista = new ArtistasModel();
        $datos=[
            'artista_id'=> $this-> request->getPost('txt_codigo'),
            'apellido'=> $this-> request->getPost('txt_apellido'),
            'nombre'=> $this-> request->getPost('txt_nombre'),
            'fecha_nacimiento'=> $this-> request->getPost('txt_nacimiento'),
            'fecha_muerte'=> $this-> request->getPost('txt_muerte'),
            'pais_id'=> $this-> request->getPost('txt_pais'),

        ];
        print_r($datos);
        $artista->insert($datos);
        return $this->index();
    }

    public function eliminarArtistas($id){
        echo "Codigo Seleccionado: ". $id;
        $artista = new ArtistasModel();
        $artista->delete($id); 
        return $this->index();
    }

   public function buscarArtistas($codigo){
        echo "codigo seleccionado para busqueda: ". $codigo;
        $artista = new ArtistasModel();    
        $datos['datos']= $artista->where('artista_id',$codigo)->first();
        return view('form_editar_artistas',$datos);
    }

    public function modificarArtistas(){
        $artista=new ArtistasModel();
        $datos=[
            'artista_id'=> $this-> request->getPost('txt_codigo'),
            'apellido'=> $this-> request->getPost('txt_apellido'),
            'nombre'=> $this-> request->getPost('txt_nombre'),
            'fecha_nacimiento'=> $this-> request->getPost('txt_nacimiento'),
            'fecha_muerte'=> $this-> request->getPost('txt_muerte'),
            'pais_id'=> $this-> request->getPost('txt_pais')
        ];
        $codigo = $this->request->getpost('txt_codigo');
        $artista->update($codigo, $datos);
        return $this->index();
    }

}
