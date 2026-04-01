<?php

namespace App\Models;

use CodeIgniter\Model;

class RankingModel extends Model
{
    protected $table = 'ranking_karyawan';
    protected $primaryKey = 'id_karyawan';
    protected $returnType = 'array';
}