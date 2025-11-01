<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

use Illuminate\Support\Facades\DB;
use App\Helpers\AppHelp;

class BuildingData implements FromCollection, WithHeadings, WithStyles, WithDrawings
{
    private $images = []; // store images row-wise

    protected $buildingId;

    public function __construct($buildingId = null){
        $this->buildingId = $buildingId;

        set_time_limit(0);
        ini_set('memory_limit', '512M');
    }

    public function headings(): array {
        return [[
            "SlNo",
            "RegId",
            "EScode",
            "FirstName",
            "LastName",
            "Photo",
            "Gender",
            "Age",
            "Mobile",
            "City",
            "Location",
            "Building",
            "RoomName",
            "BedName",
            "Status",
            "ArrDate",
            "ArrTime",
            "DepDate",
            "DepTime",
            "Tag"
        ]];
    }

    public function styles(Worksheet $sheet)
    {
        $styleArray = [
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ];
        $sheet->getStyle($sheet->calculateWorksheetDimension())->applyFromArray($styleArray);

        return [
            1 => ['font' => ['bold' => true, 'size' => 10]],
        ];
    }

    public function collection(){
        $data = DB::table('accomodations as a')
            ->leftJoin('event_settings as e','a.event_id','=','e.event_id')
            ->leftJoin('buildings as b','a.building_id','=','b.id')
            ->leftJoin('locations as l','b.location','=','l.id')
            ->leftJoin('rooms as r','a.room_id','=','r.id')
            ->leftJoin('beds as bed','a.bed_id','=','bed.id')
            ->leftJoin('lead_settings as ls','a.segregate','=','ls.id')
            ->select([
                DB::raw('IFNULL(a.reg_id, "") as reg_id'),
                DB::raw('IFNULL(e.event_short_code, "") as event_short_code'),
                DB::raw('IFNULL(a.fname, "") as fname'),
                DB::raw('IFNULL(a.lname, "") as lname'),
                DB::raw('IFNULL(a.photo, "") as photo'),
                DB::raw('IFNULL(a.gender, "") as gender'),
                DB::raw('IFNULL(a.age, "") as age'),
                DB::raw('IFNULL(a.city, "") as city'),
                DB::raw('IFNULL(a.mobile, "") as mobile'),
                DB::raw('IFNULL(b.name, "") as build_name'),
                DB::raw('IFNULL(r.name, "") as room_name'),
                DB::raw('IFNULL(bed.name, "") as bed_name'),
                DB::raw('IFNULL(l.name, "") as location'),
                DB::raw('IFNULL(a.status, "") as status'),
                DB::raw('DATE(a.arrival_date) as arrival_date'),
                DB::raw('DATE_FORMAT(a.arrival_date, "%h:%i %p") as arrival_time'),
                DB::raw('DATE(a.departure_date) as departure_date'),
                DB::raw('DATE_FORMAT(a.departure_date, "%h:%i %p") as departure_time'),
                DB::raw('IFNULL(ls.name, "") as tag_name'),
            ])
            ->whereNotIn('a.status',[3,7,8])
            ->where('a.building_id','=',$this->buildingId)
            ->orderBy('a.created_at','asc')
            ->get();

        $arr = [];
        $count = 1;

        foreach ($data as $index => $val) {
            // Save image path for later
            if (!empty($val->photo)) {
                $this->images[$index + 2] = public_path('uploads/photos/'.$val->photo); 
                // Row offset (+2 because row 1 is headings)
            }

            $arr[] = [
                'id' => $count++,
                'regId' => $val->reg_id,
                'event_short_code' => $val->event_short_code,
                'fname' => $val->fname,
                'lname' => $val->lname,
                'photo' => '', // leave blank, image will be inserted
                'gender' => $val->gender,
                'age' => $val->age,
                'mobile' => $val->mobile,
                'city' => $val->city,
                'location' => $val->location,
                'building' => $val->build_name,
                'room' => $val->room_name,
                'bed' => $val->bed_name,
                'status' => AppHelp::status($val->status)['name'],
                'arrival_date' => $val->arrival_date,
                'arrival_time' => $val->arrival_time,
                'departure_date' => $val->departure_date,
                'departure_time' => $val->departure_time,
                'tag_name' => $val->tag_name,
            ];
        }

        return collect($arr);
    }

    public function drawings()
    {
        $drawings = [];

        foreach ($this->images as $row => $path) {
            if (file_exists($path)) {
                $drawing = new Drawing();
                $drawing->setPath($path);
                $drawing->setHeight(40); // set image height
                $drawing->setCoordinates('F' . $row); // Photo column = "F"
                $drawings[] = $drawing;
            }
        }

        return $drawings;
    }
}
