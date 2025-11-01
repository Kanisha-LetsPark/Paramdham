<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

// Import
use Maatwebsite\Excel\Concerns\WithHeadings;

// DB;
use Illuminate\Support\Facades\DB;

class Foc implements FromCollection, WithHeadings
{

    protected $from_date;
    protected $to_date;

    public function __construct($from_date = null, $to_date = null){
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        set_time_limit(0);
    }

    public function headings():array{

        return [
            "#",
            "FOC",
            "Amount",
            "2W",
            "4W",
            "Date"
        ];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        
        $data = DB::table('details_transaction')
                ->select('foc','amount','entry_time',
                    DB::raw('(CASE WHEN vehicle_type = "2" THEN "2-Wheeler" ELSE "" END) as two_w'),
                    DB::raw('(CASE WHEN vehicle_type = "4" THEN "4-Wheeler" ELSE "" END) as four_w'),
                )
                ->whereDate('entry_time','>=',$this->from_date)
                ->whereDate('entry_time','<=',$this->to_date)
                ->where('foc','=',1)
                ->get();

        $arr = array();

        foreach($data as $key => $val){
            $val_['id'] = ($key + 1);
            $val_['foc'] = $val->foc;
            $val_['amount'] = $val->amount;
            $val_['two_w'] = $val->two_w;
            $val_['four_w'] = $val->four_w;
            $val_['date'] = date('Y-m-d',strtotime($val->entry_time));
            array_push($arr,$val_);
        }

        return collect($arr);

    }
    
}
