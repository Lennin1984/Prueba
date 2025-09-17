<?php

namespace App\Models;

use CodeIgniter\Model;

Class ArtistasModel extends Model
{
    protected $table='artistas';
    //* agregamos un Atributo iniciamos con minuscula 
    //*  el otro con mayusculas
    protected $primaryKey ='artista_id';
    protected $allowedFields=[
        'artista_id','nombre','apellido','fecha_nacimiento', 'fecha_muerte', 'pais_id',
    ];
}



