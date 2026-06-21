<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\PenerimaanModel;
use App\Models\PengeluaranModel;
use CodeIgniter\I18n\Time;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use TCPDF;

class Export extends BaseController
{
    private array $headerStyle = [
        'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F46E5']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    ];

    private array $headerStyleGreen = [
        'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '059669']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    ];

    private array $headerStyleRed = [
        'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DC2626']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    ];

    public function excel()
    {
        $barangModel = new BarangModel();
        $masukModel  = new PenerimaanModel();
        $keluarModel = new PengeluaranModel();

        $spreadsheet = new Spreadsheet();
        $this->fillSheetBarang($spreadsheet->getActiveSheet(), $barangModel->getWithKategori());

        $sheetMasuk = $spreadsheet->createSheet();
        $this->fillSheetMasuk($sheetMasuk, $masukModel->getForExport());

        $sheetKeluar = $spreadsheet->createSheet();
        $this->fillSheetKeluar($sheetKeluar, $keluarModel->getForExport());

        $spreadsheet->setActiveSheetIndex(0);
        $this->downloadExcel($spreadsheet, 'MAGER_Laporan_Lengkap_' . $this->filenameTimestamp() . '.xlsx');
    }

    public function excelMasuk()
    {
        $spreadsheet = new Spreadsheet();
        $this->fillSheetMasuk($spreadsheet->getActiveSheet(), (new PenerimaanModel())->getForExport());
        $this->downloadExcel($spreadsheet, 'MAGER_Barang_Masuk_' . $this->filenameTimestamp() . '.xlsx');
    }

    public function excelKeluar()
    {
        $spreadsheet = new Spreadsheet();
        $this->fillSheetKeluar($spreadsheet->getActiveSheet(), (new PengeluaranModel())->getForExport());
        $this->downloadExcel($spreadsheet, 'MAGER_Barang_Keluar_' . $this->filenameTimestamp() . '.xlsx');
    }

    public function pdf()
    {
        $barangModel = new BarangModel();
        $masukModel  = new PenerimaanModel();
        $keluarModel = new PengeluaranModel();

        $pdf = $this->initPdf('Laporan Lengkap Gudang');
        $this->pdfSectionBarang($pdf, $barangModel->getWithKategori(), $barangModel->getDashboardStats());
        $this->pdfSectionMasuk($pdf, $masukModel->getForExport());
        $this->pdfSectionKeluar($pdf, $keluarModel->getForExport());
        $this->downloadPdf($pdf, 'MAGER_Laporan_Lengkap_' . $this->filenameTimestamp() . '.pdf');
    }

    public function pdfMasuk()
    {
        $pdf = $this->initPdf('Laporan Barang Masuk');
        $this->pdfSectionMasuk($pdf, (new PenerimaanModel())->getForExport(), true);
        $this->downloadPdf($pdf, 'MAGER_Barang_Masuk_' . $this->filenameTimestamp() . '.pdf');
    }

    public function pdfKeluar()
    {
        $pdf = $this->initPdf('Laporan Barang Keluar');
        $this->pdfSectionKeluar($pdf, (new PengeluaranModel())->getForExport(), true);
        $this->downloadPdf($pdf, 'MAGER_Barang_Keluar_' . $this->filenameTimestamp() . '.pdf');
    }

    private function fillSheetBarang(Worksheet $sheet, array $barang): void
    {
        $sheet->setTitle('Data Barang');
        $lastCol = 'J';
        $this->excelTitle($sheet, 'Laporan Data Barang', $lastCol);

        $headers = ['No', 'Kode', 'Nama Barang', 'Kategori', 'Stok', 'Satuan', 'Harga Beli', 'Harga Jual', 'Lokasi Rak', 'Keterangan'];
        $this->excelHeaders($sheet, $headers, 4, $this->headerStyle);

        $row = 5;
        $no  = 1;
        foreach ($barang as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item['kode_barang']);
            $sheet->setCellValue('C' . $row, $item['nama_barang']);
            $sheet->setCellValue('D' . $row, $item['nama_kategori']);
            $sheet->setCellValue('E' . $row, $item['jumlah_stok']);
            $sheet->setCellValue('F' . $row, $item['satuan']);
            $sheet->setCellValue('G' . $row, $item['harga_beli']);
            $sheet->setCellValue('H' . $row, $item['harga_jual']);
            $sheet->setCellValue('I' . $row, $item['lokasi_rak'] ?? '-');
            $sheet->setCellValue('J' . $row, $item['keterangan'] ?? '-');
            $sheet->getStyle('G' . $row . ':H' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $row++;
        }

        $this->excelBorder($sheet, 'A5:' . $lastCol . ($row - 1));
        $this->excelAutoSize($sheet, range('A', $lastCol));
    }

    private function fillSheetMasuk(Worksheet $sheet, array $data): void
    {
        $sheet->setTitle('Barang Masuk');
        $lastCol = 'L';
        $this->excelTitle($sheet, 'Laporan Barang Masuk (Inbound)', $lastCol);

        $headers = ['No', 'No Terima', 'No PO', 'Supplier', 'Tanggal Terima', 'Kode Barang', 'Nama Barang', 'Jumlah', 'Satuan', 'Kualitas', 'Status QC', 'Petugas'];
        $this->excelHeaders($sheet, $headers, 4, $this->headerStyleGreen);

        $row = 5;
        $no  = 1;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item['no_terima']);
            $sheet->setCellValue('C' . $row, $item['no_po']);
            $sheet->setCellValue('D' . $row, $item['supplier']);
            $sheet->setCellValue('E' . $row, date('d/m/Y', strtotime($item['tanggal_terima'])));
            $sheet->setCellValue('F' . $row, $item['kode_barang']);
            $sheet->setCellValue('G' . $row, $item['nama_barang']);
            $sheet->setCellValue('H' . $row, $item['jumlah']);
            $sheet->setCellValue('I' . $row, $item['satuan']);
            $sheet->setCellValue('J' . $row, ucfirst($item['kualitas']));
            $sheet->setCellValue('K' . $row, ucfirst($item['status_qc']));
            $sheet->setCellValue('L' . $row, $item['petugas']);
            $row++;
        }

        $this->excelBorder($sheet, 'A5:' . $lastCol . max(4, $row - 1));
        $this->excelAutoSize($sheet, range('A', $lastCol));
    }

    private function fillSheetKeluar(Worksheet $sheet, array $data): void
    {
        $sheet->setTitle('Barang Keluar');
        $lastCol = 'M';
        $this->excelTitle($sheet, 'Laporan Barang Keluar (Outbound)', $lastCol);

        $headers = ['No', 'No Keluar', 'No SO', 'Customer', 'Tanggal Keluar', 'Kode Barang', 'Nama Barang', 'Jumlah', 'Satuan', 'Picking', 'Packing', 'Kurir', 'No Resi'];
        $this->excelHeaders($sheet, $headers, 4, $this->headerStyleRed);

        $row = 5;
        $no  = 1;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item['no_keluar'] ?? '-');
            $sheet->setCellValue('C' . $row, $item['no_so']);
            $sheet->setCellValue('D' . $row, $item['customer']);
            $sheet->setCellValue('E' . $row, $item['tanggal_keluar'] ? date('d/m/Y', strtotime($item['tanggal_keluar'])) : '-');
            $sheet->setCellValue('F' . $row, $item['kode_barang']);
            $sheet->setCellValue('G' . $row, $item['nama_barang']);
            $sheet->setCellValue('H' . $row, $item['jumlah']);
            $sheet->setCellValue('I' . $row, $item['satuan']);
            $sheet->setCellValue('J' . $row, ucfirst($item['status_picking'] ?? '-'));
            $sheet->setCellValue('K' . $row, ucfirst($item['status_packing'] ?? '-'));
            $sheet->setCellValue('L' . $row, $item['kurir'] ?? '-');
            $sheet->setCellValue('M' . $row, $item['no_resi'] ?? '-');
            $row++;
        }

        $this->excelBorder($sheet, 'A5:' . $lastCol . max(4, $row - 1));
        $this->excelAutoSize($sheet, range('A', $lastCol));
    }

    private function excelTitle(Worksheet $sheet, string $subtitle, string $lastCol): void
    {
        $sheet->mergeCells('A1:' . $lastCol . '1');
        $sheet->setCellValue('A1', 'MAGER - Manajemen Gudang Efektif & Rapi');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:' . $lastCol . '2');
        $sheet->setCellValue('A2', $subtitle . ' - ' . $this->reportTimestamp());
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }

    private function excelHeaders(Worksheet $sheet, array $headers, int $row, array $style): void
    {
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . $row, $header);
            $col++;
        }
        $lastCol = chr(ord('A') + count($headers) - 1);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->applyFromArray($style);
    }

    private function excelBorder(Worksheet $sheet, string $range): void
    {
        if (str_contains($range, '5:') && ! str_ends_with($range, '4')) {
            $sheet->getStyle($range)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }
    }

    private function excelAutoSize(Worksheet $sheet, array $columns): void
    {
        foreach ($columns as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
    }

    private function downloadExcel(Spreadsheet $spreadsheet, string $filename): void
    {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    private function initPdf(string $title): TCPDF
    {
        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('MAGER');
        $pdf->SetAuthor('MAGER System');
        $pdf->SetTitle($title);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 10);

        return $pdf;
    }

    private function pdfHeader(TCPDF $pdf, string $subtitle): void
    {
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 8, 'MAGER - Manajemen Gudang Efektif & Rapi', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 11);
        $pdf->Cell(0, 6, $subtitle, 0, 1, 'C');
        $pdf->Cell(0, 6, 'Dicetak: ' . $this->reportTimestampPdf(), 0, 1, 'C');
        $pdf->Ln(3);
    }

    private function pdfSectionBarang(TCPDF $pdf, array $barang, array $stats): void
    {
        $pdf->AddPage();
        $this->pdfHeader($pdf, 'Laporan Data Barang Gudang');

        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->SetFillColor(79, 70, 229);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->Cell(40, 7, 'Ringkasan', 1, 0, 'C', true);
        $pdf->Cell(40, 7, 'Nilai', 1, 1, 'C', true);

        $pdf->SetFont('helvetica', '', 9);
        $pdf->SetTextColor(0, 0, 0);
        $summary = [
            'Total Jenis Barang' => $stats['total_barang'],
            'Total Stok'         => number_format($stats['total_stok']),
            'Stok Rendah'        => $stats['stok_rendah'],
            'Nilai Inventori'    => 'Rp ' . number_format($stats['nilai_inventori'], 0, ',', '.'),
        ];
        $fill = false;
        foreach ($summary as $label => $value) {
            $pdf->SetFillColor(240, 240, 255);
            $pdf->Cell(40, 6, $label, 1, 0, 'L', $fill);
            $pdf->Cell(40, 6, $value, 1, 1, 'R', $fill);
            $fill = ! $fill;
        }
        $pdf->Ln(5);

        $cols    = [8, 22, 55, 30, 15, 18, 28, 28, 22, 50];
        $headers = ['No', 'Kode', 'Nama Barang', 'Kategori', 'Stok', 'Satuan', 'Harga Beli', 'Harga Jual', 'Rak', 'Keterangan'];
        $this->pdfTableHeader($pdf, $headers, $cols, [79, 70, 229]);

        $pdf->SetFont('helvetica', '', 7);
        $no = 1;
        $fill = false;
        foreach ($barang as $item) {
            $this->pdfCheckPageBreak($pdf, $headers, $cols, [79, 70, 229]);
            $pdf->SetFillColor(245, 245, 255);
            $pdf->Cell($cols[0], 6, $no++, 1, 0, 'C', $fill);
            $pdf->Cell($cols[1], 6, $item['kode_barang'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[2], 6, $item['nama_barang'], 1, 0, 'L', $fill);
            $pdf->Cell($cols[3], 6, $item['nama_kategori'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[4], 6, $item['jumlah_stok'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[5], 6, $item['satuan'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[6], 6, number_format($item['harga_beli'], 0, ',', '.'), 1, 0, 'R', $fill);
            $pdf->Cell($cols[7], 6, number_format($item['harga_jual'], 0, ',', '.'), 1, 0, 'R', $fill);
            $pdf->Cell($cols[8], 6, $item['lokasi_rak'] ?? '-', 1, 0, 'C', $fill);
            $pdf->Cell($cols[9], 6, substr($item['keterangan'] ?? '-', 0, 40), 1, 1, 'L', $fill);
            $fill = ! $fill;
        }
    }

    private function pdfSectionMasuk(TCPDF $pdf, array $data, bool $standalone = false): void
    {
        $pdf->AddPage();
        $this->pdfHeader($pdf, 'Laporan Barang Masuk (Inbound)');

        if (empty($data)) {
            $pdf->SetFont('helvetica', 'I', 10);
            $pdf->Cell(0, 10, 'Belum ada data penerimaan barang.', 0, 1, 'C');

            return;
        }

        $cols    = [8, 22, 22, 35, 22, 22, 45, 15, 15, 18, 18, 30];
        $headers = ['No', 'No Terima', 'No PO', 'Supplier', 'Tgl Terima', 'Kode', 'Nama Barang', 'Qty', 'Satuan', 'Kualitas', 'QC', 'Petugas'];
        $this->pdfTableHeader($pdf, $headers, $cols, [5, 150, 105]);

        $pdf->SetFont('helvetica', '', 7);
        $no = 1;
        $fill = false;
        foreach ($data as $item) {
            $this->pdfCheckPageBreak($pdf, $headers, $cols, [5, 150, 105]);
            $pdf->SetFillColor(236, 253, 245);
            $pdf->Cell($cols[0], 6, $no++, 1, 0, 'C', $fill);
            $pdf->Cell($cols[1], 6, $item['no_terima'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[2], 6, $item['no_po'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[3], 6, substr($item['supplier'], 0, 20), 1, 0, 'L', $fill);
            $pdf->Cell($cols[4], 6, date('d/m/Y', strtotime($item['tanggal_terima'])), 1, 0, 'C', $fill);
            $pdf->Cell($cols[5], 6, $item['kode_barang'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[6], 6, substr($item['nama_barang'], 0, 28), 1, 0, 'L', $fill);
            $pdf->Cell($cols[7], 6, $item['jumlah'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[8], 6, $item['satuan'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[9], 6, ucfirst($item['kualitas']), 1, 0, 'C', $fill);
            $pdf->Cell($cols[10], 6, ucfirst($item['status_qc']), 1, 0, 'C', $fill);
            $pdf->Cell($cols[11], 6, substr($item['petugas'], 0, 18), 1, 1, 'L', $fill);
            $fill = ! $fill;
        }
    }

    private function pdfSectionKeluar(TCPDF $pdf, array $data, bool $standalone = false): void
    {
        $pdf->AddPage();
        $this->pdfHeader($pdf, 'Laporan Barang Keluar (Outbound)');

        if (empty($data)) {
            $pdf->SetFont('helvetica', 'I', 10);
            $pdf->Cell(0, 10, 'Belum ada data pengeluaran barang.', 0, 1, 'C');

            return;
        }

        $cols    = [8, 22, 22, 35, 22, 22, 40, 12, 12, 18, 18, 25, 25];
        $headers = ['No', 'No Keluar', 'No SO', 'Customer', 'Tgl Keluar', 'Kode', 'Nama Barang', 'Qty', 'Satuan', 'Picking', 'Packing', 'Kurir', 'Resi'];
        $this->pdfTableHeader($pdf, $headers, $cols, [220, 38, 38]);

        $pdf->SetFont('helvetica', '', 7);
        $no = 1;
        $fill = false;
        foreach ($data as $item) {
            $this->pdfCheckPageBreak($pdf, $headers, $cols, [220, 38, 38]);
            $pdf->SetFillColor(254, 242, 242);
            $pdf->Cell($cols[0], 6, $no++, 1, 0, 'C', $fill);
            $pdf->Cell($cols[1], 6, $item['no_keluar'] ?? '-', 1, 0, 'C', $fill);
            $pdf->Cell($cols[2], 6, $item['no_so'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[3], 6, substr($item['customer'], 0, 20), 1, 0, 'L', $fill);
            $pdf->Cell($cols[4], 6, $item['tanggal_keluar'] ? date('d/m/Y', strtotime($item['tanggal_keluar'])) : '-', 1, 0, 'C', $fill);
            $pdf->Cell($cols[5], 6, $item['kode_barang'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[6], 6, substr($item['nama_barang'], 0, 25), 1, 0, 'L', $fill);
            $pdf->Cell($cols[7], 6, $item['jumlah'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[8], 6, $item['satuan'], 1, 0, 'C', $fill);
            $pdf->Cell($cols[9], 6, ucfirst($item['status_picking'] ?? '-'), 1, 0, 'C', $fill);
            $pdf->Cell($cols[10], 6, ucfirst($item['status_packing'] ?? '-'), 1, 0, 'C', $fill);
            $pdf->Cell($cols[11], 6, substr($item['kurir'] ?? '-', 0, 14), 1, 0, 'C', $fill);
            $pdf->Cell($cols[12], 6, substr($item['no_resi'] ?? '-', 0, 14), 1, 1, 'C', $fill);
            $fill = ! $fill;
        }
    }

    private function pdfTableHeader(TCPDF $pdf, array $headers, array $cols, array $rgb): void
    {
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->SetFillColor($rgb[0], $rgb[1], $rgb[2]);
        $pdf->SetTextColor(255, 255, 255);
        foreach ($headers as $i => $header) {
            $pdf->Cell($cols[$i], 7, $header, 1, 0, 'C', true);
        }
        $pdf->Ln();
        $pdf->SetTextColor(0, 0, 0);
    }

    private function pdfCheckPageBreak(TCPDF $pdf, array $headers, array $cols, array $rgb): void
    {
        if ($pdf->GetY() > 180) {
            $pdf->AddPage();
            $this->pdfTableHeader($pdf, $headers, $cols, $rgb);
            $pdf->SetFont('helvetica', '', 7);
        }
    }

    private function downloadPdf(TCPDF $pdf, string $filename): void
    {
        $pdf->Output($filename, 'D');
        exit;
    }

    private function now(): Time
    {
        return Time::now(app_timezone());
    }

    private function reportTimestamp(): string
    {
        return $this->now()->format('d/m/Y H:i:s');
    }

    private function reportTimestampPdf(): string
    {
        return $this->now()->format('d/m/Y H:i:s') . ' WIB';
    }

    private function filenameTimestamp(): string
    {
        return $this->now()->format('Ymd_His');
    }
}
