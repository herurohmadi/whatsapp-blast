<?php

namespace App\Services;

use App\Models\CampaignRecipient;
use DateTimeInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class CampaignExport
{
    /** Batas baris detail per ekspor agar aman terhadap batas memori PHP. */
    public const MAX_DETAIL_ROWS = 5000;

    /** Ukuran chunk query detail penerima. */
    private const DETAIL_CHUNK = 500;

    /** Unduh riwayat terfilter ke file XLSX dua sheet: Ringkasan & Detail Pesan. */
    public function download(Collection $campaigns, array $filters)
    {
        $spreadsheet = new Spreadsheet();

        $summary = $spreadsheet->getActiveSheet();
        $summary->setTitle('Ringkasan');

        $detail = $spreadsheet->createSheet();
        $detail->setTitle('Detail Pesan');

        $this->buildSummary($summary, $campaigns, $filters);
        $this->buildDetail($detail, $campaigns, $filters);

        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);
        $filename = 'riwayat-pesan_'.now()->format('Y-m-d_His').'.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
        ]);
    }

    private function buildSummary(Worksheet $sheet, Collection $campaigns, array $filters): void
    {
        $this->title($sheet, 'A1:K1', 'RIWAYAT PENGIRIMAN PESAN', $this->periodLabel($filters));
        $headers = [
            'No', 'Judul Campaign', 'Status', 'Dibuat',
            'Kirim Pertama', 'Kirim Terakhir', 'Total',
            'Terkirim', 'Gagal', 'Menunggu', 'Dibatalkan',
        ];
        $this->header($sheet, $headers, 'A4:K4');

        $row = 5;
        $no = 1;
        $totals = ['total' => 0, 'sent' => 0, 'failed' => 0, 'pending' => 0, 'cancelled' => 0];

        // Agregat per campaign dihitung di database (bukan memuat seluruh recipient ke memori).
        $aggregates = CampaignRecipient::query()
            ->whereIn('campaign_id', $campaigns->pluck('id')->all())
            ->activityBetween($filters)
            ->selectRaw('campaign_id, status, count(*) as c, min(sent_at) as first_sent_at, max(sent_at) as last_sent_at')
            ->groupBy('campaign_id', 'status')
            ->get()
            ->groupBy('campaign_id');

        foreach ($campaigns as $campaign) {
            $byStatus = $aggregates->get($campaign->id, collect())->keyBy('status');
            $countOf = fn (string $status) => (int) ($byStatus->get($status)->c ?? 0);

            $sent = $countOf('sent');
            $failed = $countOf('failed');
            $pending = $countOf('pending') + $countOf('sending');
            $cancelled = $countOf('cancelled');
            $total = $sent + $failed + $pending + $cancelled;

            $totals['total'] += $total;
            $totals['sent'] += $sent;
            $totals['failed'] += $failed;
            $totals['pending'] += $pending;
            $totals['cancelled'] += $cancelled;

            $sentRow = $byStatus->get('sent');

            $sheet->setCellValue("A{$row}", $no++);
            $this->text($sheet, "B{$row}", $campaign->title);
            $this->text($sheet, "C{$row}", $this->campaignStatus($campaign->status)[0]);
            $this->writeDate($sheet, "D{$row}", $campaign->created_at);
            $this->writeDate($sheet, "E{$row}", $sentRow->first_sent_at ?? null);
            $this->writeDate($sheet, "F{$row}", $sentRow->last_sent_at ?? null);
            $sheet->setCellValue("G{$row}", $total);
            $sheet->setCellValue("H{$row}", $sent);
            $sheet->setCellValue("I{$row}", $failed);
            $sheet->setCellValue("J{$row}", $pending);
            $sheet->setCellValue("K{$row}", $cancelled);

            $this->statusFill($sheet, "C{$row}", $this->campaignStatus($campaign->status)[1]);
            $sheet->getRowDimension($row)->setRowHeight(24);
            $row++;
        }

        if ($campaigns->isEmpty()) {
            $sheet->mergeCells('A5:K5');
            $sheet->setCellValue('A5', 'Tidak ada data pada filter yang dipilih.');
            $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row = 6;
        } else {
            $lastData = $row - 1;
            $this->body($sheet, "A5:K{$lastData}");

            $sheet->mergeCells("A{$row}:B{$row}");
            $sheet->setCellValue("A{$row}", 'TOTAL');
            $sheet->setCellValue("G{$row}", $totals['total']);
            $sheet->setCellValue("H{$row}", $totals['sent']);
            $sheet->setCellValue("I{$row}", $totals['failed']);
            $sheet->setCellValue("J{$row}", $totals['pending']);
            $sheet->setCellValue("K{$row}", $totals['cancelled']);
            $sheet->getStyle("A{$row}:K{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '0A2554']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E5F2FD']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D8E6F8']]],
            ]);
        }

        $this->finishSheet(
            $sheet,
            'A4:K4',
            $row,
            [6, 34, 14, 18, 18, 18, 9, 10, 10, 11, 12],
            $campaigns->isEmpty() ? 5 : $row - 1
        );
    }

    private function buildDetail(Worksheet $sheet, Collection $campaigns, array $filters): void
    {
        $this->title($sheet, 'A1:J1', 'DETAIL PESAN', $this->periodLabel($filters));
        $headers = [
            'No', 'Judul Campaign', 'Nama Penerima', 'Nomor', 'Isi Pesan',
            'Status', 'Waktu Kirim', 'Keterangan', 'Simulasi', 'ID',
        ];
        $this->header($sheet, $headers, 'A4:J4');

        $row = 5;
        $no = 1;

        foreach ($campaigns as $campaign) {
            // Query detail diproses per chunk (tidak memuat semua penerima sekaligus).
            $campaign->recipients()
                ->activityBetween($filters)
                ->chunkById(self::DETAIL_CHUNK, function ($recipients) use ($sheet, $campaign, &$row, &$no) {
                    foreach ($recipients as $recipient) {
                        $sheet->setCellValue("A{$row}", $no++);
                        $this->text($sheet, "B{$row}", $campaign->title);
                        $this->text($sheet, "C{$row}", $recipient->name);
                        $sheet->setCellValueExplicit("D{$row}", (string) $recipient->phone, DataType::TYPE_STRING);
                        $this->text($sheet, "E{$row}", $recipient->message);
                        $this->text($sheet, "F{$row}", $recipient->status_label);
                        $this->writeDate($sheet, "G{$row}", $recipient->sent_at);
                        $this->text($sheet, "H{$row}", $recipient->error ?: '-');
                        $this->text($sheet, "I{$row}", $recipient->simulated ? 'Ya' : 'Tidak');
                        $sheet->setCellValue("J{$row}", $recipient->id);

                        $this->statusFill($sheet, "F{$row}", $this->recipientStatus($recipient->status));
                        $sheet->getRowDimension($row)->setRowHeight(30);
                        $row++;
                    }
                });
        }

        if ($no === 1) {
            $sheet->mergeCells('A5:J5');
            $sheet->setCellValue('A5', 'Tidak ada detail pesan pada filter yang dipilih.');
            $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row = 6;
        } else {
            $lastData = $row - 1;
            $this->body($sheet, "A5:J{$lastData}");
            $sheet->getStyle("E5:E{$lastData}")
                ->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP);
            $sheet->getStyle("H5:H{$lastData}")
                ->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP);
        }

        $this->finishSheet($sheet, 'A4:J4', $row, [6, 28, 20, 18, 62, 13, 18, 34, 11, 9]);
    }

    private function title(Worksheet $sheet, string $range, string $title, string $subtitle): void
    {
        [$start] = explode(':', $range);
        $sheet->mergeCells($range);
        $sheet->setCellValue($start, $title);
        $sheet->getStyle($start)->applyFromArray([
            'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '061A45']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(36);

        $end = substr($range, strpos($range, ':') + 1);
        $sheet->mergeCells("A2:{$end}");
        $sheet->setCellValue('A2', $subtitle);
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['size' => 9, 'color' => ['rgb' => '274472']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EAF3FD']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(24);
        $sheet->getRowDimension(3)->setRowHeight(8);
    }

    private function header(Worksheet $sheet, array $headers, string $range): void
    {
        $col = 'A';
        foreach ($headers as $text) {
            $sheet->setCellValue($col.'4', $text);
            $col++;
        }

        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0A4A9C']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D8E6F8']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(30);
    }

    private function body(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['size' => 9, 'color' => ['rgb' => '1F3555']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E3ECF8']]],
        ]);

        [$start, $end] = explode(':', $range);
        $startRow = (int) preg_replace('/\D/', '', $start);
        $endRow = (int) preg_replace('/\D/', '', $end);
        $endCol = preg_replace('/\d/', '', $end);

        for ($r = $startRow; $r <= $endRow; $r++) {
            if (($r - $startRow) % 2 === 1) {
                $sheet->getStyle("A{$r}:{$endCol}{$r}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F5F9FE');
            }
        }
    }

    private function finishSheet(Worksheet $sheet, string $headerRange, int $lastRow, array $widths, ?int $filterEnd = null): void
    {
        $col = 'A';
        foreach ($widths as $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
            $col++;
        }

        $filterEnd ??= $lastRow;
        if ($filterEnd > 4) {
            [$start] = explode(':', $headerRange);
            $startCol = preg_replace('/\d/', '', $start);
            $endCol = preg_replace('/\d/', '', explode(':', $headerRange)[1]);
            $sheet->setAutoFilter("{$startCol}4:{$endCol}{$filterEnd}");
        }

        $sheet->freezePane('A5');

        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(1, 4);
        $sheet->getHeaderFooter()->setOddFooter('&LWA Layanan - POS KC Bantul 55700&CHalaman &P dari &N&R&D H:i');
        $sheet->setShowGridlines(false);
    }

    /** Tulis teks secara eksplisit sebagai string (mencegah teks diawali "=" dianggap formula Excel). */
    private function text(Worksheet $sheet, string $cell, mixed $value): void
    {
        $sheet->setCellValueExplicit($cell, (string) $value, DataType::TYPE_STRING);
    }

    private function writeDate(Worksheet $sheet, string $cell, mixed $date): void
    {
        if (! $date) {
            $sheet->setCellValue($cell, '-');

            return;
        }

        $value = $date instanceof DateTimeInterface ? $date : Carbon::parse((string) $date);
        $sheet->setCellValue($cell, ExcelDate::PHPToExcel($value));
        $sheet->getStyle($cell)->getNumberFormat()->setFormatCode('dd/mm/yyyy hh:mm');
    }

    private function statusFill(Worksheet $sheet, string $cell, string $rgb): void
    {
        $sheet->getStyle($cell)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => $rgb]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $this->softColor($rgb)]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
    }

    private function campaignStatus(string $status): array
    {
        return match ($status) {
            'completed' => ['Selesai', '167A54'],
            'cancelled' => ['Dibatalkan', '55696B'],
            default     => ['Berjalan', '00699A'],
        };
    }

    private function recipientStatus(string $status): string
    {
        return match ($status) {
            'sent'      => '167A54',
            'failed'    => 'C4473D',
            'cancelled' => '55696B',
            default     => 'A8731A',
        };
    }

    private function softColor(string $rgb): string
    {
        return match ($rgb) {
            '167A54' => 'DEF6EC',
            'C4473D' => 'FDE9E6',
            '55696B' => 'E8EFF0',
            'A8731A' => 'FFF1D9',
            default  => 'E1F1FB',
        };
    }

    private function periodLabel(array $filters): string
    {
        $from = $filters['date_from'] ?? null;
        $to = $filters['date_to'] ?? null;

        if ($from && $to) {
            $periode = Carbon::parse($from)->format('d/m/Y').' s/d '.Carbon::parse($to)->format('d/m/Y');
        } elseif ($from) {
            $periode = 'Mulai '.Carbon::parse($from)->format('d/m/Y');
        } elseif ($to) {
            $periode = 'Sampai '.Carbon::parse($to)->format('d/m/Y');
        } else {
            $periode = 'Seluruh data';
        }

        return 'Periode aktivitas: '.$periode.'   |   Diekspor: '.now()->format('d/m/Y H:i')
            .'   |   WA Layanan - POS KC Bantul 55700';
    }
}
