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

use App\Helpers\AppHelp;

class RoomDetailExport implements FromCollection, WithHeadings, WithStyles
{

    private $drawings = [];
    private $rowCount = 1;


    protected $date;
    protected $roomId;
    protected $buildingId;

    public function __construct($buildingId = null,$roomId=null,$date=null){
        $this->buildingId = $buildingId;
        $this->roomId = $roomId;
        $this->date = $date;
        
        set_time_limit(0);
        ini_set('memory_limit', '512M');
    }


    public function headings(): array {
        return [
            [
                "SlNo",
                "RegId",
                "BedName",
                "Name",
                "Mobile",
                "City",
                "ArrivalDate",
                "ArrivalTime",
                "DepartureDate",
                "DepartureTime",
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

        $date = $this->date;
  
        $data = DB::table('accomodations as a')
        ->leftJoin('event_settings as e','a.event_id','=','e.event_id')
        ->leftJoin('buildings as b','a.building_id','=','b.id')
        ->leftJoin('locations as l','b.location','=','l.id')
        ->leftJoin('rooms as r','a.room_id','=','r.id')
        ->leftJoin('beds as bed','a.bed_id','=','bed.id')
        ->select([
            DB::raw('IFNULL(e.event_name, "") as event_name'),
            DB::raw('IFNULL(a.reg_id, "") as reg_id'),
            DB::raw('IFNULL(a.fname, "") as fname'),
            DB::raw('IFNULL(a.lname, "") as lname'),
            DB::raw('IFNULL(a.gender, "") as gender'),
            DB::raw('IFNULL(a.age, "") as age'),
            DB::raw('IFNULL(a.city, "") as city'),
            DB::raw('IFNULL(a.mobile, "") as mobile'),
            DB::raw('IFNULL(b.name, "") as build_name'),
            DB::raw('IFNULL(r.name, "") as room_name'),
            DB::raw('IFNULL(bed.name, "") as bed_name'),
            DB::raw('IFNULL(l.name, "") as location'),
            DB::raw('IFNULL(a.status, "") as status'),
            DB::raw('IFNULL(DATE(a.arrival_date), "") as arrival_date'),
            DB::raw('IFNULL(DATE_FORMAT(a.arrival_date, "%h:%i %p"), "") as arrival_time'),
            DB::raw('IFNULL(DATE(a.departure_date), "") as departure_date'),
            DB::raw('IFNULL(DATE_FORMAT(a.departure_date, "%h:%i %p"), "") as departure_time'),
        ]);

        
        // $data = $data->whereIn('a.status',[5,6,7,8]);

        $data = $data->where('a.building_id','=',$this->buildingId);
        $data = $data->where('a.room_id','=',$this->roomId);

        $data = $data->where(function ($query) use ($date) {
            if (!empty($date)) {
                $query->whereDate('departure_date', $date)
                      ->orWhereDate('arrival_date', $date);
            }
        });

        $data = $data->orderBy('a.created_at','asc');

        $data = $data->get()->toArray();

        $dataChunks = array_chunk($data, 100);

        $arr = [];
        $count = 1;

        foreach ($dataChunks as $chunk) {
            foreach ($chunk as $val) { 
                $val_ = [
                    'id' => $count++,
                    'regId' => $val->reg_id,
                    'bed' => $val->bed_name,
                    'name' => $val->fname." ".$val->lname,
                    'mobile' => $val->mobile,
                    'city' => $val->city,
                    'arrival_date' => $val->arrival_date,
                    'arrival_time' => $val->arrival_time,
                    'departure_date' => $val->departure_date,
                    'departure_time' => $val->departure_time,
                ];

                $arr[] = $val_;
            }
        }

        return collect($arr);


    }
    

}
