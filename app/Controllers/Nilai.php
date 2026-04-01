<?php

namespace App\Controllers;

use App\Models\NilaiModel;
use App\Models\KaryawanModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;

class Nilai extends BaseController
{
    public function index()
    {
        $model = new \App\Models\NilaiModel();

        $data['nilai'] = $model
            ->select('karyawan.nama, 
            bagian.nama_bagian as bagian, 
            jabatan.nama_jabatan as jabatan,
            SUM(CASE WHEN kriteria_id=1 THEN nilai ELSE 0 END) as kinerja,
            SUM(CASE WHEN kriteria_id=2 THEN nilai ELSE 0 END) as disiplin,
            SUM(CASE WHEN kriteria_id=3 THEN nilai ELSE 0 END) as kehadiran')
            ->join('karyawan', 'karyawan.id = nilai.karyawan_id')
            ->join('bagian', 'bagian.id = karyawan.bagian_id')
            ->join('jabatan', 'jabatan.id = karyawan.jabatan_id')
            ->groupBy('karyawan.id')
            ->findAll();

        return view('nilai/index', $data);
    }

    public function create()
    {
        $karyawan = new KaryawanModel();

        return view('Nilai/create', [
            'karyawan' => $karyawan->findAll()
        ]);
    }

   public function simpan()
    {
        $model = new NilaiModel();

        $karyawan_id = $this->request->getPost('karyawan_id');

        // Kinerja
        $model->save([
            'karyawan_id' => $karyawan_id,
            'kriteria_id' => 1,
            'nilai' => $this->request->getPost('nilai_kinerja')
        ]);

        // Disiplin
        $model->save([
            'karyawan_id' => $karyawan_id,
            'kriteria_id' => 2,
            'nilai' => $this->request->getPost('nilai_disiplin')
        ]);

        // Kehadiran
        $model->save([
            'karyawan_id' => $karyawan_id,
            'kriteria_id' => 3,
            'nilai' => $this->request->getPost('nilai_kehadiran')
        ]);

        return redirect()->to('/nilai');
    }

    public function ranking()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                karyawan.nama,
                bagian.nama_bagian,
                jabatan.nama_jabatan,
                SUM(nilai.nilai) AS total_nilai
            FROM nilai
            JOIN karyawan ON karyawan.id = nilai.karyawan_id
            JOIN bagian ON bagian.id = karyawan.bagian_id
            JOIN jabatan ON jabatan.id = karyawan.jabatan_id
            GROUP BY karyawan.id
            ORDER BY total_nilai DESC
        ");

        $data['ranking'] = $query->getResultArray();

        return view('nilai/ranking', $data);
    }

        public function edit($id)
    {
        $model = new NilaiModel();

        $nilai = $model->where('karyawan_id',$id)->findAll();

        $data = [
            'karyawan_id' => $id,
            'kinerja' => $nilai[0]['nilai'] ?? 0,
            'disiplin' => $nilai[1]['nilai'] ?? 0,
            'kehadiran' => $nilai[2]['nilai'] ?? 0,
        ];

        return view('nilai/edit',$data);
    }

    public function update($id)
    {
        $model = new NilaiModel();

        $model->where([
            'karyawan_id' => $id,
            'kriteria_id' => 1
        ])->set([
            'nilai' => $this->request->getPost('nilai_kinerja')
        ])->update();

        $model->where([
            'karyawan_id' => $id,
            'kriteria_id' => 2
        ])->set([
            'nilai' => $this->request->getPost('nilai_disiplin')
        ])->update();

        $model->where([
            'karyawan_id' => $id,
            'kriteria_id' => 3
        ])->set([
            'nilai' => $this->request->getPost('nilai_kehadiran')
        ])->update();

        return redirect()->to('/nilai');
    }
    
    public function exportExcel()
{
    $model = new \App\Models\NilaiModel();

    $data = $model
        ->select('karyawan.nama,
        bagian.nama_bagian as bagian,
        jabatan.nama_jabatan as jabatan,
        SUM(CASE WHEN kriteria_id=1 THEN nilai ELSE 0 END) as kinerja,
        SUM(CASE WHEN kriteria_id=2 THEN nilai ELSE 0 END) as disiplin,
        SUM(CASE WHEN kriteria_id=3 THEN nilai ELSE 0 END) as kehadiran')
        ->join('karyawan', 'karyawan.id = nilai.karyawan_id')
        ->join('bagian', 'bagian.id = karyawan.bagian_id')
        ->join('jabatan', 'jabatan.id = karyawan.jabatan_id')
        ->groupBy('karyawan.id')
        ->findAll();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1', 'No');
    $sheet->setCellValue('B1', 'Nama');
    $sheet->setCellValue('C1', 'Bagian');
    $sheet->setCellValue('D1', 'Jabatan');
    $sheet->setCellValue('E1', 'Kinerja');
    $sheet->setCellValue('F1', 'Disiplin');
    $sheet->setCellValue('G1', 'Kehadiran');

    $row = 2;
    $no = 1;

    foreach ($data as $p) {

        $sheet->setCellValue('A'.$row, $no++);
        $sheet->setCellValue('B'.$row, $p['nama']);
        $sheet->setCellValue('C'.$row, $p['bagian']);
        $sheet->setCellValue('D'.$row, $p['jabatan']);
        $sheet->setCellValue('E'.$row, $p['kinerja']);
        $sheet->setCellValue('F'.$row, $p['disiplin']);
        $sheet->setCellValue('G'.$row, $p['kehadiran']);

        $row++;
    }

    $writer = new Xlsx($spreadsheet);

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="data_nilai.xlsx"');
    header('Cache-Control: max-age=0');

    $writer->save('php://output');
}

   public function exportPdf()
{
    $model = new \App\Models\NilaiModel();

    $data['nilai'] = $model
        ->select('karyawan.nama,
        bagian.nama_bagian as bagian,
        jabatan.nama_jabatan as jabatan,
        SUM(CASE WHEN kriteria_id=1 THEN nilai ELSE 0 END) as kinerja,
        SUM(CASE WHEN kriteria_id=2 THEN nilai ELSE 0 END) as disiplin,
        SUM(CASE WHEN kriteria_id=3 THEN nilai ELSE 0 END) as kehadiran')
        ->join('karyawan', 'karyawan.id = nilai.karyawan_id')
        ->join('bagian', 'bagian.id = karyawan.bagian_id')
        ->join('jabatan', 'jabatan.id = karyawan.jabatan_id')
        ->groupBy('karyawan.id')
        ->findAll();

    $html = view('nilai/pdf', $data);

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("data_nilai.pdf", ["Attachment" => true]);
}
}