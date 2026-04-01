<?php

namespace App\Controllers;

use App\Models\KaryawanModel;
use App\Models\BagianModel;
use App\Models\JabatanModel;

class Karyawan extends BaseController
{
    public function index()
    {
        $model = new KaryawanModel();

        $data['karyawan'] = $model
            ->select('karyawan.*, bagian.nama_bagian, jabatan.nama_jabatan')
            ->join('bagian', 'bagian.id = karyawan.bagian_id')
            ->join('jabatan', 'jabatan.id = karyawan.jabatan_id')
            ->findAll();

        return view('karyawan/index', $data);
    }

    public function create()
    {
        $bagian = new BagianModel();
        $jabatan = new JabatanModel();

        $data['bagian'] = $bagian->findAll();
        $data['jabatan'] = $jabatan->findAll();

        return view('karyawan/create', $data);
    }

    public function store()
    {
        $model = new KaryawanModel();

        $model->save([
            'nama' => $this->request->getPost('nama'),
            'bagian_id' => $this->request->getPost('bagian_id'),
            'jabatan_id' => $this->request->getPost('jabatan_id')
        ]);

        return redirect()->to('/karyawan');
    }

    public function edit($id)
    {
        $model = new KaryawanModel();
        $bagian = new BagianModel();
        $jabatan = new JabatanModel();

        $data['karyawan'] = $model->find($id);
        $data['bagian'] = $bagian->findAll();
        $data['jabatan'] = $jabatan->findAll();

        return view('karyawan/edit', $data);
    }

    public function update($id)
    {
        $model = new KaryawanModel();

        $model->update($id, [
            'nama' => $this->request->getPost('nama'),
            'bagian_id' => $this->request->getPost('bagian_id'),
            'jabatan_id' => $this->request->getPost('jabatan_id')
        ]);

        return redirect()->to('/karyawan');
    }

    public function delete($id)
    {
        $nilaiModel = new \App\Models\NilaiModel();
        $karyawanModel = new \App\Models\KaryawanModel();

        // hapus nilai yang berhubungan dengan karyawan
        $nilaiModel->where('karyawan_id', $id)->delete();

        // baru hapus karyawan
        $karyawanModel->delete($id);

        return redirect()->to('/karyawan');
    }

    public function show($id)
    {
        $model = new KaryawanModel();

        $karyawan = $model
            ->select('karyawan.*, bagian.nama_bagian, jabatan.nama_jabatan')
            ->join('bagian', 'bagian.id = karyawan.bagian_id')
            ->join('jabatan', 'jabatan.id = karyawan.jabatan_id')
            ->where('karyawan.id', $id)
            ->first();

        if (!$karyawan) {
            return redirect()->to('/karyawan')->with('error','Data tidak ditemukan');
        }

        return view('karyawan/show', [
            'karyawan' => $karyawan
        ]);
    }
    public function export()
    {
        $model = new KaryawanModel();

        $data = $model
            ->select('karyawan.*, bagian.nama_bagian, jabatan.nama_jabatan')
            ->join('bagian','bagian.id = karyawan.bagian_id')
            ->join('jabatan','jabatan.id = karyawan.jabatan_id')
            ->findAll();

        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=data_karyawan.xls");

        echo "<table border='1'>";
        echo "<tr>
                <th>Nama</th>
                <th>Bagian</th>
                <th>Jabatan</th>
            </tr>";

        foreach($data as $d){
            echo "<tr>
                    <td>{$d['nama']}</td>
                    <td>{$d['nama_bagian']}</td>
                    <td>{$d['nama_jabatan']}</td>
                </tr>";
        }

        echo "</table>";
    }

    public function exportPdf()
    {
        $model = new \App\Models\KaryawanModel();
        $data['karyawan'] = $model
            ->select('karyawan.*, bagian.nama_bagian, jabatan.nama_jabatan')
            ->join('bagian', 'bagian.id = karyawan.bagian_id')
            ->join('jabatan', 'jabatan.id = karyawan.jabatan_id')
            ->findAll();

        $html = view('karyawan/pdf', $data);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("data_karyawan.pdf");
    }

    public function exportExcel()
    {
        $model = new \App\Models\KaryawanModel();

        $karyawan = $model
            ->select('karyawan.*, bagian.nama_bagian, jabatan.nama_jabatan')
            ->join('bagian', 'bagian.id = karyawan.bagian_id')
            ->join('jabatan', 'jabatan.id = karyawan.jabatan_id')
            ->findAll();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Bagian');
        $sheet->setCellValue('D1', 'Jabatan');

        $row = 2;
        $no = 1;

        foreach ($karyawan as $k) {
            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $k['nama']);
            $sheet->setCellValue('C'.$row, $k['nama_bagian']);
            $sheet->setCellValue('D'.$row, $k['nama_jabatan']);
            $row++;
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="data_karyawan.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
}