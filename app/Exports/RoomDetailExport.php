<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class RoomDetailExport implements FromCollection, WithStyles
{
    protected $buildingId;
    protected $roomId;
    protected $date;

    protected $arrivalHeaderRow = 2;
    protected $departureHeaderRow = null;


    public function __construct($buildingId = null, $roomId = null, $date = null)
    {
        $this->buildingId = $buildingId;
        $this->roomId = $roomId;
        $this->date = $date;

        set_time_limit(0);
        ini_set('memory_limit', '512M');
    }


    public function styles(Worksheet $sheet){

        $sheet->getStyle($sheet->calculateWorksheetDimension())->applyFromArray([
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        if ($this->arrivalHeaderRow) {
            $sheet->getStyle("A{$this->arrivalHeaderRow}:H{$this->arrivalHeaderRow}")
                ->getFont()->setBold(true);
        }

        if ($this->departureHeaderRow) {
            $sheet->getStyle("A{$this->departureHeaderRow}:H{$this->departureHeaderRow}")
                ->getFont()->setBold(true);
        }

        return [];
    }



    // Arrival data
    private function getArrivalData(){

        return DB::table('accomodations as a')
            ->leftJoin('beds as bed', 'a.bed_id', '=', 'bed.id')
            ->leftJoin('rooms as r', 'a.room_id', '=', 'r.id')
            ->leftJoin('buildings as b', 'a.building_id', '=', 'b.id')
            ->select([
                'a.reg_id',
                'a.fname',
                'a.lname',
                'a.mobile',
                'a.city',
                DB::raw('IFNULL(b.name, "") as build_name'),
                DB::raw('IFNULL(r.name, "") as room_name'),
                DB::raw('bed.name as bed_name'),
                DB::raw('DATE(a.arrival_date) as arrival_date'),
                DB::raw('DATE_FORMAT(a.arrival_date, "%h:%i %p") as arrival_time'),
            ])
            ->where('a.building_id', '=', $this->buildingId)
            ->where('a.room_id', '=', $this->roomId)
            ->when($this->date, fn($q) => $q->whereDate('a.arrival_date', $this->date))
            ->orderBy('a.arrival_date')
            ->get();
    }


    // departure data
    private function getDepartureData(){

        return DB::table('accomodations as a')
            ->leftJoin('beds as bed', 'a.bed_id', '=', 'bed.id')
            ->leftJoin('rooms as r', 'a.room_id', '=', 'r.id')
            ->leftJoin('buildings as b', 'a.building_id', '=', 'b.id')
            ->select([
                'a.reg_id',
                'a.fname',
                'a.lname',
                'a.mobile',
                'a.city',
                DB::raw('IFNULL(b.name, "") as build_name'),
                DB::raw('IFNULL(r.name, "") as room_name'),
                DB::raw('bed.name as bed_name'),
                DB::raw('DATE(a.departure_date) as departure_date'),
                DB::raw('DATE_FORMAT(a.departure_date, "%h:%i %p") as departure_time'),
            ])
            ->where('a.building_id', '=', $this->buildingId)
            ->where('a.room_id', '=', $this->roomId)
            ->when($this->date, fn($q) => $q->whereDate('a.departure_date', $this->date))
            ->orderBy('a.departure_date')
            ->get();
    }


    // collections
    public function collection(){

        $rows = [];

        // === ARRIVAL SECTION ===
        $rows[] = ['ARRIVAL [' . count($arrivalData = $this->getArrivalData()) . ']'];
        $this->arrivalHeaderRow = count($rows) + 1;
        $rows[] = ['#', 'Reg Id', 'Bed','Room','Building', 'Name', 'Mobile', 'City', 'Arrival Date', 'Arrival Time'];

        foreach ($arrivalData as $index => $val) {
            $rows[] = [
                $index + 1,
                $val->reg_id,
                $val->bed_name,
                $val->room_name,
                $val->build_name,
                $val->fname . ' ' . $val->lname,
                $val->mobile,
                $val->city,
                $val->arrival_date,
                $val->arrival_time,
            ];
        }

        // ✅ Add two blank rows after arrival data
        $rows[] = ['', '', '', '', '', '', '', '','',''];
        $rows[] = ['', '', '', '', '', '', '', '','',''];


        // === DEPARTURE SECTION ===
        $rows[] = ['DEPARTURE [' . count($departureData = $this->getDepartureData()) . ']'];
        $rows[] = ['#', 'Reg Id', 'Bed','Room','Building', 'Name', 'Mobile', 'City', 'Departure Date', 'Departure Time'];
        $this->departureHeaderRow = count($rows);

        foreach ($departureData as $index => $val) {
            $rows[] = [
                $index + 1,
                $val->reg_id,
                $val->bed_name,
                $val->room_name,
                $val->build_name,
                $val->fname . ' ' . $val->lname,
                $val->mobile,
                $val->city,
                $val->departure_date,
                $val->departure_time,
            ];
        }

        return collect($rows);
    }




}
