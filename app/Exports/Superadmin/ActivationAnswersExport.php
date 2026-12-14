<?php

namespace App\Exports\Superadmin;

use App\Models\User;
use App\Models\ActivationQuestion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ActivationAnswersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    protected $questions;

    public function __construct()
    {
        // Ambil semua pertanyaan aktif untuk membangun struktur kolom
        $this->questions = ActivationQuestion::orderBy('order', 'asc')->get();
    }

    public function collection()
    {
        // Eager load untuk performa maksimal (menghindari N+1 query)
        return User::where('is_activated', true)
                   ->with(['activationAnswers'])
                   ->latest('updated_at')
                   ->get();
    }

    public function headings(): array
    {
        $headers = [
            'ID Sistem',
            'Nama Lengkap',
            'Email Peserta',
            'Tanggal Aktivasi'
        ];

        foreach ($this->questions as $q) {
            // Kita ambil label dari tiap definisi input di dalam pertanyaan tersebut
            // Agar jika satu pertanyaan punya 3 input (Nama, Tgl, Alamat), muncul 3 kolom
            $definitions = $q->response_definitions ?? [];
            foreach ($definitions as $def) {
                $headers[] = $q->title . ' (' . ($def['label'] ?? 'Jawaban') . ')';
            }
        }

        return $headers;
    }

    public function map($user): array
    {
        $row = [
            $user->id,
            $user->name,
            $user->email,
            $user->updated_at->format('d/m/Y H:i'),
        ];

        foreach ($this->questions as $q) {
            $answer = $user->activationAnswers->where('activation_question_id', $q->id)->first();
            $definitions = $q->response_definitions ?? [];

            foreach ($definitions as $def) {
                $fieldId = $def['id'] ?? null;

                if ($answer && $fieldId && isset($answer->content[$fieldId])) {
                    $val = $answer->content[$fieldId];

                    if (is_array($val)) {
                        $row[] = implode(", ", $val);
                    } else {
                        // Jika isinya path file (ada tulisan 'public/'), kita bersihkan atau beri tanda
                        $row[] = str_contains((string)$val, 'public/') ? 'File: ' . basename($val) : $val;
                    }
                } else {
                    $row[] = '-';
                }
            }
        }

        return $row;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Row 1 (Header)
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0D9488'] // Teal color
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();
                $range = 'A1:' . $highestColumn . $highestRow;

                // 1. Tambahkan Border ke seluruh cell yang ada datanya
                $sheet->getStyle($range)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // 2. Wrap text untuk kolom jawaban agar tidak memanjang ke samping
                $sheet->getStyle('E2:' . $highestColumn . $highestRow)->getAlignment()->setWrapText(true);

                // 3. Freeze Pane (Baris 1 tetap kelihatan saat scroll)
                $sheet->freezePane('A2');

                // 4. Baris selang-seling (Zebra striping) untuk kemudahan membaca
                for ($i = 2; $i <= $highestRow; $i++) {
                    if ($i % 2 == 0) {
                        $sheet->getStyle('A' . $i . ':' . $highestColumn . $i)->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('F3F4F6');
                    }
                }
            },
        ];
    }
}
