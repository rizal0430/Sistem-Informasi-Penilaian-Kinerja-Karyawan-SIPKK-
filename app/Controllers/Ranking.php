<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\RangkingModel;

class Ranking extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
        SELECT 
        k.nama,
        SUM(n.nilai * kr.bobot)/100 AS total_nilai
        FROM nilai n
        JOIN karyawan k ON k.id = n.karyawan_id
        JOIN kriteria kr ON kr.id = n.kriteria_id
        GROUP BY k.id
        ORDER BY total_nilai DESC
        ");

        $data['ranking'] = $query->getResult();

        return view('ranking/index',$data);
    }

    public function ranking()
    {
        $model = new \App\Models\NilaiModel();

        $data['ranking'] = $model
            ->select('karyawan.nama, 
                bagian.nama_bagian as bagian, 
                jabatan.nama_jabatan as jabatan,
                SUM(CASE WHEN kriteria_id=1 THEN nilai ELSE 0 END) as kinerja,
                SUM(CASE WHEN kriteria_id=2 THEN nilai ELSE 0 END) as disiplin,
                SUM(CASE WHEN kriteria_id=3 THEN nilai ELSE 0 END) as kehadiran,
                (
                    (SUM(CASE WHEN kriteria_id=1 THEN nilai ELSE 0 END) * 0.5) +
                    (SUM(CASE WHEN kriteria_id=2 THEN nilai ELSE 0 END) * 0.3) +
                    (SUM(CASE WHEN kriteria_id=3 THEN nilai ELSE 0 END) * 0.2)
                ) as total')
            ->join('karyawan', 'karyawan.id = nilai.karyawan_id')
            ->join('bagian', 'bagian.id = karyawan.bagian_id')
            ->join('jabatan', 'jabatan.id = karyawan.jabatan_id')
            ->groupBy('karyawan.id')
            ->orderBy('total', 'DESC')
            ->findAll();

        return view('Nilai/ranking', $data);
    }
    }