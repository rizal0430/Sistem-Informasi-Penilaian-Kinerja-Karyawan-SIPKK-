<?php

namespace App\Models;

use CodeIgniter\Model;

class BagianModel extends Model
{
    protected $table = 'bagian';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_bagian'
    ];
}