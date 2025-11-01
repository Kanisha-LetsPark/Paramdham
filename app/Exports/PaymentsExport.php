<?php 
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class PaymentsExport implements FromCollection, WithHeadings, WithMapping, WithDrawings
{
    protected $payments;

    public function __construct($payments) { $this->payments = $payments; }

    public function collection() { return $this->payments; }

    public function headings(): array {
        return ['ID','Event Name','Customer Name','Amount','Date of Payment','Mode of Payment','Status','Attachment'];
    }

    public function map($payment): array {
        return [
            $payment->id,
            $payment->event->event_name ?? '-',
            $payment->accomodation 
            ? $payment->accomodation->fname . ' ' . $payment->accomodation->lname 
            : '-',
            $payment->amount,
            $payment->date_of_payment,
            $payment->mode_of_payment,
            $payment->status,
            $payment->attachment ? basename($payment->attachment) : '-',
        ];
    }

    public function drawings($payment = null)
    {
        $drawings = [];

        foreach ($this->payments as $key => $payment) {
            // Only proceed if there’s a valid image
            if ($payment->attachment) {
                $ext = strtolower(pathinfo($payment->attachment, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png'])) {

                    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                    $drawing->setName('Attachment');
                    $drawing->setDescription('Attachment Image');
                    $drawing->setPath(storage_path('app/public/' . $payment->attachment));

                    // Height in pixels
                    $drawing->setHeight(50);

                    // Column H (Attachment) and row = $key + 2 (because row 1 = headings)
                    $drawing->setCoordinates('H' . ($key + 2));

                    $drawings[] = $drawing;
                }
            }
        }

        return $drawings;
    }

}
