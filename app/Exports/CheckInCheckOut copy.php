<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

use Illuminate\Support\Facades\DB;

class CheckInCheckOut implements FromCollection, WithHeadings, WithStyles, WithMapping, WithDrawings,WithEvents
{

    private $drawings = [];
    private $rowCount = 1;


    protected $fdate;
    protected $tdate;

    public function __construct($fdate = null, $tdate = null){
        $this->fdate = $fdate;
        $this->tdate = $tdate;

        set_time_limit(0);
        ini_set('memory_limit', '512M');
    }


    public function headings(): array
    {
        return [
            [
                "SlNo",
                "RegId",
                "Photo",
                "Name",
                "Gender",
                "Age",
                "Address",
                "Mobile",
                "Association",
                "Member",
                "Agency Name",
                "Visit Purpose",
                "Duration",
                "Accomodation",
                "Total People",
                "Arrival Date",
                "Departure Date",
                "Register Date"
            ]
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $styleArray = [
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ];

        // Apply style array to all cells in the sheet
        $sheet->getStyle($sheet->calculateWorksheetDimension())->applyFromArray($styleArray);

        // Optionally, you can specify styles for headers separately, if needed.
        return [
            // Apply bold and increased font size to header rows as an example
            1 => ['font' => ['bold' => true, 'size' => 10]],
            // 2 => ['font' => ['bold' => true, 'size' => 10]],
        ];
    }



    public function collection(){
  
        $data = DB::table('accomodations as a');
        // Date wise search
        if(isset($this->fdate) && isset($this->tdate)){
            $data = $data->whereDate('a.created_at','>=',date('Y-m-d',strtotime($this->fdate)));
            $data = $data->whereDate('a.created_at','<=',date('Y-m-d',strtotime($this->tdate)));
        } else {
            $data = $data->whereDate('a.created_at','=',date('Y-m-d'));
        }

        $data = $data->whereIn('a.status',[5,6,7,8]);

        $data = $data->orderBy('a.created_at','asc');

        $data = $data->get()->toArray();

        $data_ = array_chunk($data,200);

        $arr = array();

        $count = 1;

        foreach($data_ as $data){

            foreach($data as $key => $val){

                $val_['id'] = $count;
                $val_['regId'] = $val->reg_id;
                $val_['photo'] = $val->photo;
                $val_['name'] = $val->fname." ".$val->lname;
                $val_['gender'] = $val->gender;
                $val_['age'] = $val->age;
                $val_['address'] = $val->address.','.$val->address1.','.$val->city.','.$val->state.','.$val->zipcode;
                $val_['mobile'] = $val->mobile;
                $val_['associtian'] = $val->association;
                $val_['member'] = $val->member;
                $val_['agency_name'] = $val->agency_name;
                $val_['visit_purpose'] = $val->visit_purpose;
                $val_['duration'] = $val->duration;
                $val_['accomodation'] = $val->accomodation;
                $val_['total_people'] = $val->total_people;
                $val_['arrival_date'] = date('Y-m-d H:i:s A',strtotime($val->arrival_date));
                $val_['departure_date'] = date('Y-m-d H:i:s A',strtotime($val->departure_date));
                $val_['created_at'] = date('Y-m-d H:i:s A',strtotime($val->created_at));

    
                array_push($arr,$val_);

                $count++;

            }

        }

        return collect($arr);



    }


    public function map($row): array {

        $this->rowCount++;


        // Assuming $row['photos'] contains the photo filename stored in the 'storage/app/public/photos' directory

        $photo = public_path('register/photo/' . $row['photo']);

        if (file_exists($photo) && !is_dir($photo)) {

            $name = strtotime($row['arrival_date']);

            $drawing = new Drawing();
            $drawing->setName($name);
            $drawing->setDescription($name);
            $drawing->setPath($photo);
            $drawing->setHeight(50);
            $drawing->setCoordinates('C' . $this->rowCount); // Assuming the photo is in the 6th column
            $this->drawings[] = $drawing;
        }

        return [
            $row['id'],
            $row['regId'],
            '',
            $row['name'],
            $row['gender'],
            $row['age'],
            $row['address'],
            $row['mobile'],
            $row['associtian'],
            $row['member'],
            $row['agency_name'],
            $row['visit_purpose'],
            $row['duration'],
            $row['accomodation'],
            $row['total_people'],
            $row['arrival_date'],
            $row['departure_date'],
        ];
    }


    public function drawings()
    {
        return $this->drawings;
    }


    // height and width set
    // public function registerEvents(): array{
    //     return [
    //         AfterSheet::class => function(AfterSheet $event) {
    //             // Set column widths
    //             $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(10);
    //             $event->sheet->getDelegate()->getColumnDimension('B')->setWidth(20);
    //             $event->sheet->getDelegate()->getColumnDimension('C')->setWidth(20);
    //             $event->sheet->getDelegate()->getColumnDimension('D')->setWidth(20);
    //             $event->sheet->getDelegate()->getColumnDimension('E')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('F')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('G')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('H')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('I')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('J')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('K')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('L')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('M')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('N')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('O')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('P')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('Q')->setWidth(30);
    //             $event->sheet->getDelegate()->getColumnDimension('R')->setWidth(30);

    //             // Get the length of the data
    //             $dataLength = $this->rowCount;

    //             // Set row heights for all rows with data plus the heading row
    //             for ($row = 2; $row <= $dataLength; $row++) {
    //                 $event->sheet->getDelegate()->getRowDimension($row)->setRowHeight(40);
    //             }


    //             // // Add border to each sub-row
    //             // $borderStyle = [
    //             //     'borders' => [
    //             //         'bottom' => [
    //             //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
    //             //             'color' => ['argb' => '000000'],  // black color
    //             //         ],
    //             //     ],
    //             // ];
    
    //             // // Loop through the rows and apply the border after each sub-row
    //             // for ($row = 2; $row <= $dataLength; $row += 2) {
    //             //     // Apply border after sub-row
    //             //     $event->sheet->getDelegate()->getStyle('A' . $row . ':R' . $row)->applyFromArray($borderStyle);
    //             // }

    //         },
    //     ];
    // }



    // public function registerEvents(): array {
    //     return [
    //         AfterSheet::class => function(AfterSheet $event) {
    //             // Set column widths
    //             $columns = range('A', 'R');
    //             foreach ($columns as $column) {
    //                 $event->sheet->getDelegate()->getColumnDimension($column)->setWidth(30);
    //             }
    
    //             // Get the length of the data
    //             $dataLength = $this->rowCount;
    
    //             // Set row heights for all rows with data plus the heading row
    //             for ($row = 2; $row <= $dataLength; $row++) {
    //                 $event->sheet->getDelegate()->getRowDimension($row)->setRowHeight(40);
    //             }
    
    //             // // Border style definition
    //             // $borderStyle = [
    //             //     'borders' => [
    //             //         'bottom' => [
    //             //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
    //             //             'color' => ['argb' => '000000'],  // black color
    //             //         ],
    //             //     ],
    //             // ];
    
    //             // // Track the current row
    //             // $rowCount = 2; // Start from the first data row
    //             // while ($rowCount <= $dataLength) {
    //             //     // Check if the current row is a sub-row (e.g., starting with 'P')
    //             //     if (strpos($event->sheet->getDelegate()->getCell('A' . $rowCount)->getValue(), 'P') === 0) {
    //             //         // Move through the sub-rows
    //             //         $subRowCount = 0; // To track the number of sub-rows
    //             //         while ($rowCount <= $dataLength && strpos($event->sheet->getDelegate()->getCell('A' . $rowCount)->getValue(), 'P') === 0) {
    //             //             $subRowCount++;
    //             //             $rowCount++;
    //             //         }
    //             //         // After exiting the inner loop, apply border to the row before the first sub-row
    //             //         if ($subRowCount > 0) {
    //             //             $event->sheet->getDelegate()->getStyle('A' . ($rowCount - $subRowCount) . ':R' . ($rowCount - $subRowCount))->applyFromArray($borderStyle);
    //             //         }
    //             //     } else {
    //             //         // If not a sub-row, just move to the next row
    //             //         $rowCount++;
    //             //     }
    //             // }
    //         },
    //     ];
    // }



    public function registerEvents(): array {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Set column widths
                $columns = range('A', 'R');
                foreach ($columns as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setWidth(30);
                }
    
                // Get the length of the data
                $dataLength = $this->rowCount;
    
                // Set row heights for all rows with data plus the heading row
                for ($row = 2; $row <= $dataLength; $row++) {
                    $event->sheet->getDelegate()->getRowDimension($row)->setRowHeight(40);
                }
    
                // Border style definition
                $borderStyle = [
                    'borders' => [
                        'bottom' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],  // black color
                        ],
                    ],
                ];
    
                // Track the current row
                $rowCount = 2; // Start from the first data row
                while ($rowCount <= $dataLength) {
                    // Check if the current row is a sub-row (e.g., starting with 'P')
                    if (strpos($event->sheet->getDelegate()->getCell('A' . $rowCount)->getValue(), 'P') === 0) {
                        // Move through the sub-rows
                        while ($rowCount <= $dataLength && strpos($event->sheet->getDelegate()->getCell('A' . $rowCount)->getValue(), 'P') === 0) {
                            $rowCount++;
                        }
                        // After exiting the inner loop, apply border to the row before the first main row of the next accommodation entry
                        if ($rowCount <= $dataLength) {
                            $event->sheet->getDelegate()->getStyle('A' . ($rowCount - 1) . ':R' . ($rowCount - 1))->applyFromArray($borderStyle);
                        }
                    } else {
                        // If not a sub-row, just move to the next row
                        $rowCount++;
                    }
                }
            },
        ];
    }
    
    
    
    
    
    
    

}
