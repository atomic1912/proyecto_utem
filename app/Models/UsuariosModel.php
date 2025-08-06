<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuariosModel extends Model
{
    protected $table            = 'usuario';
    protected $primaryKey       = 'correo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
    'contrasena'
    ,'correo'
    ,'id_equipo'
    ,'id_tipousuario'
    ,'id_ubicacion'
    ,'nombreCompleto'
    ,'numeroControlUsuario'
    ,'telefono'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;

}
