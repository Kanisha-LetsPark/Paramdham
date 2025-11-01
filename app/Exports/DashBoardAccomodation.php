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

class DashBoardAccomodation implements FromCollection, WithHeadings, WithStyles, WithMapping, WithDrawings,WithEvents
{

    private $drawings = [];
    private $rowCount = 1;


    protected $fdate;
    protected $tdate;
    protected $dateType;
    protected $gender;
    protected $status;

    public function __construct($fdate = null, $tdate = null,$dateType = null,$gender=null,$status=null){
        $this->fdate = $fdate;
        $this->tdate = $tdate;
        $this->dateType = $dateType;
        $this->gender = $gender;
        $this->status = $status; 

        set_time_limit(0);
        ini_set('memory_limit', '512M');
    }


    // public function headings(): array
    // {
    //     return [
    //         [
    //             "SlNo",
    //             "RegId",
    //             "Photo",
    //             "Name",
    //             "Gender",
    //             "Age",
    //             "City",
    //             "Address",
    //             "Mobile",
    //             "Association",
    //             "Member",
    //             "Agency Name",
    //             "Visit Purpose",
    //             "Duration",
    //             "Accomodation",
    //             "Total People",
    //             "Arrival Date",
    //             "Departure Date",
    //             "Register Date"
    //         ]
    //     ];
    // }

    public function headings(): array {
        return [
            [
                "SlNo",
                "EventName",
                "RegId",
                "Photo",
                "Name",
                "Gender",
                "Age",
                "City",
                "Address",
                "Mobile",
                "Association",
                "Member",
                "Agency Name",
                "Visit Purpose",
                "Duration",
                "Accomodation",
                "Total People",
                "StayDays",
                "Arrival Date",
                "Arrival Time",
                "Departure Date",
                "Departure Time",
                "Register Date",
                "Register Time",
                "Status",
                "SevaTypes",
                "SevaSkills",
                "SevaWhy",
                "Comments",

                // Additional fields
                "Reference",
                "Participated",
                "Expected",
                "Specific Learn",
                "Emergency Mobile",
                "Relationship",
                "Email",
                "Marital Status",
                "Education",
                "Occupation",
                "Registration Type",
                "Studied",
                "Participant Sadhana",
                "Goal Sadhana",
                "Designation",
                "Zone Center",
                "Sanidhya Before",
                "Sangh Name",
                "Tap Sadhana",
                "Name Daughter-in-Law",
                "Name In-Law",
                "Photo Daughter-in-Law",
                "Photo In-Law",
                "Mobile Daughter-in-Law",
                "Mobile In-Law",
                "Age Daughter-in-Law",
                "Age Mother-in-Law"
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



    // public function collection(){
  
    //     $data = DB::table('accomodations as a');
    //     // Date wise search
    //     if(isset($this->fdate) && isset($this->tdate)){
    //         $data = $data->whereDate('a.created_at','>=',date('Y-m-d',strtotime($this->fdate)));
    //         $data = $data->whereDate('a.created_at','<=',date('Y-m-d',strtotime($this->tdate)));
    //     } else {
    //         $data = $data->whereDate('a.created_at','=',date('Y-m-d'));
    //     }

    //     $data = $data->orderBy('a.created_at','asc');

    //     $data = $data->get()->toArray();

    //     $data_ = array_chunk($data,200);

    //     $arr = array();

    //     $count = 1;

    //     foreach($data_ as $data){

    //         foreach($data as $key => $val){

    //             $val_['id'] = $count;
    //             $val_['regId'] = $val->reg_id;
    //             $val_['photo'] = $val->photo;
    //             $val_['name'] = $val->fname." ".$val->lname;
    //             $val_['gender'] = $val->gender;
    //             $val_['age'] = $val->age;
    //             $val_['city'] = $val->city;
    //             $val_['address'] = $val->address.','.$val->address1.','.$val->city.','.$val->state.','.$val->zipcode;
    //             $val_['mobile'] = $val->mobile;
    //             $val_['associtian'] = $val->association;
    //             $val_['member'] = $val->member;
    //             $val_['agency_name'] = $val->agency_name;
    //             $val_['visit_purpose'] = $val->visit_purpose;
    //             $val_['duration'] = $val->duration;
    //             $val_['accomodation'] = $val->accomodation;
    //             $val_['total_people'] = $val->total_people;
    //             $val_['arrival_date'] = date('Y-m-d H:i:s A',strtotime($val->arrival_date));
    //             $val_['departure_date'] = date('Y-m-d H:i:s A',strtotime($val->departure_date));
    //             $val_['created_at'] = date('Y-m-d H:i:s A',strtotime($val->created_at));

    
    //             array_push($arr,$val_);

    //             $count++;

    //         }

    //     }

    //     return collect($arr);



    // }

    public function collection()
    {
        $data = DB::table('accomodations as a')
            ->leftJoin('event_settings as e','a.event_id','=','e.event_id')
            ->select([
                DB::raw('IFNULL(e.event_name, "") as event_name'),
                DB::raw('IFNULL(a.reg_id, "") as reg_id'),
                DB::raw('IFNULL(a.photo, "") as photo'),
                DB::raw('IFNULL(a.fname, "") as fname'),
                DB::raw('IFNULL(a.lname, "") as lname'),
                DB::raw('IFNULL(a.gender, "") as gender'),
                DB::raw('IFNULL(a.age, "") as age'),
                DB::raw('IFNULL(a.city, "") as city'),
                DB::raw('IFNULL(a.address, "") as address'),
                DB::raw('IFNULL(a.address1, "") as address1'),
                DB::raw('IFNULL(a.state, "") as state'),
                DB::raw('IFNULL(a.zipcode, "") as zipcode'),
                DB::raw('IFNULL(a.mobile, "") as mobile'),
                DB::raw('IFNULL(a.association, "") as association'),
                DB::raw('IFNULL(a.member, "") as member'),
                DB::raw('IFNULL(a.agency_name, "") as agency_name'),
                DB::raw('IFNULL(a.visit_purpose, "") as visit_purpose'),
                DB::raw('IFNULL(a.duration, "") as duration'),
                DB::raw('IFNULL(a.accomodation, "") as accomodation'),
                DB::raw('IFNULL(a.total_people, "") as total_people'),
                DB::raw('IFNULL(a.arrival_date, "") as arrival_date'),
                DB::raw('IFNULL(a.departure_date, "") as departure_date'),
                DB::raw('IFNULL(a.created_at, "") as created_at'),
                DB::raw('IFNULL(a.status, "") as status'),
                DB::raw('DATEDIFF(a.departure_date, a.arrival_date) + 1 as stay_days'),

                DB::raw('IFNULL(a.seva_types,"") as seva_types'),
                DB::raw('IFNULL(a.seva_skills,"") as seva_skills'),
                DB::raw('IFNULL(a.seva_why,"") as seva_why'),
                DB::raw('IFNULL(a.comments,"") as comments'),

                // Additional fields
                DB::raw('IFNULL(a.reference, "") as reference'),
                DB::raw('IFNULL(a.participated, "") as participated'),
                DB::raw('IFNULL(a.expected, "") as expected'),
                DB::raw('IFNULL(a.specific_learn, "") as specific_learn'),
                DB::raw('IFNULL(a.emobile, "") as emobile'),
                DB::raw('IFNULL(a.relationship, "") as relationship'),
                DB::raw('IFNULL(a.email, "") as email'),
                DB::raw('IFNULL(a.marital, "") as marital'),
                DB::raw('IFNULL(a.education, "") as education'),
                DB::raw('IFNULL(a.occupation, "") as occupation'),
                DB::raw('IFNULL(a.reg_type, "") as reg_type'),
                DB::raw('IFNULL(a.studied, "") as studied'),
                DB::raw('IFNULL(a.part_sadhana, "") as part_sadhana'),
                DB::raw('IFNULL(a.goal_sadhana, "") as goal_sadhana'),
                DB::raw('IFNULL(a.designation, "") as designation'),
                DB::raw('IFNULL(a.zone_center, "") as zone_center'),
                DB::raw('IFNULL(a.sanidhya_before, "") as sanidhya_before'),
                DB::raw('IFNULL(a.sangh_name, "") as sangh_name'),
                DB::raw('IFNULL(a.tap_sadhana, "") as tap_sadhana'),
                DB::raw('IFNULL(a.name_dlaw, "") as name_dlaw'),
                DB::raw('IFNULL(a.name_inlaw, "") as name_inlaw'),
                DB::raw('IFNULL(a.photo_dlaw, "") as photo_dlaw'),
                DB::raw('IFNULL(a.photo_inlaw, "") as photo_inlaw'),
                DB::raw('IFNULL(a.mobile_dlaw, "") as mobile_dlaw'),
                DB::raw('IFNULL(a.mobile_inlaw, "") as mobile_inlaw'),
                DB::raw('IFNULL(a.age_dlaw, "") as age_dlaw'),
                DB::raw('IFNULL(a.age_mlaw, "") as age_mlaw'),
            ]);

        // Date filter
        if (isset($this->fdate) && isset($this->tdate)) {
            // $data = $data->whereDate('a.created_at', '>=', date('Y-m-d', strtotime($this->fdate)))
            //             ->whereDate('a.created_at', '<=', date('Y-m-d', strtotime($this->tdate)));
            if($this->dateType == 'ARR'){
                $data->whereDate('a.arrival_date', '>=', date('Y-m-d', strtotime($this->fdate)))
                ->whereDate('a.arrival_date', '<=', date('Y-m-d', strtotime($this->tdate)));
            } 
            else if($this->dateType == 'DEP'){
                $data->whereDate('a.departure_date', '>=', date('Y-m-d', strtotime($this->fdate)))
                ->whereDate('a.departure_date', '<=', date('Y-m-d', strtotime($this->tdate)));
            } 
            else if($this->dateType == "CNF_TODAY"){
                $data->whereDate('a.confirmed_at', '>=', date('Y-m-d', strtotime($this->fdate)))
                ->whereDate('a.confirmed_at', '<=', date('Y-m-d', strtotime($this->tdate)));
            } 
            else if($this->dateType == "CNF_YEST") {
                $data->whereDate('a.confirmed_at', '>=', date('Y-m-d', strtotime($this->fdate)))
                ->whereDate('a.confirmed_at', '<=', date('Y-m-d', strtotime($this->tdate)));
            } else {
                $data->whereDate('a.created_at', '>=', date('Y-m-d', strtotime($this->fdate)))
                ->whereDate('a.created_at', '<=', date('Y-m-d', strtotime($this->tdate)));
            }
        }

        // status
        if(!empty($this->status)){
            $data = $data->whereIn('a.status',$this->status);
        }

        // Bed alloted
        if(!empty($this->dateType) && $this->dateType == "BED_ALLOT"){
            $data->whereNotNull('a.bed_id');
        }

        // Bed Not alloted
        if(!empty($this->dateType) && $this->dateType == "BED_NOTALLOT"){
            $data->whereNull('a.bed_id')->whereNotIn('a.status',[2,3,6,7]);
        }

        // Filter 
        $selectedEventId = session('selected_event_id');
        $data = $data->when(!empty($selectedEventId), function($data) use ($selectedEventId) {
            if (is_numeric($selectedEventId)) {
                return $data->where('a.event_id', $selectedEventId);
            } else {
                return $data->where('a.source', $selectedEventId);
            }
        });

        // gender
        $selectedGender = $this->gender;
        $data = $data->when(!empty($selectedGender), function($data) use ($selectedGender) {
            return $data->where('a.gender', $selectedGender);
        });


        // if deleted dont display
        $data = $data->where(function($q) {
            $q->whereNull('a.is_deleted')
            ->orWhere('a.is_deleted', '!=', 1);
        });

        $data = $data->orderBy('a.created_at', 'asc')->get()->toArray();
        $dataChunks = array_chunk($data, 100);

        $arr = [];
        $count = 1;

        foreach ($dataChunks as $chunk) {
            foreach ($chunk as $val) {
                $val_ = [
                    'id' => $count++,
                    'event_name' => $val->event_name,
                    'regId' => $val->reg_id,
                    'photo' => $val->photo,
                    'name' => $val->fname . ' ' . $val->lname,
                    'gender' => $val->gender,
                    'age' => $val->age,
                    'city' => $val->city,
                    'address' => $val->address . ',' . $val->address1 . ',' . $val->city . ',' . $val->state . ',' . $val->zipcode,
                    'mobile' => $val->mobile,
                    'association' => $val->association,
                    'member' => $val->member,
                    'agency_name' => $val->agency_name,
                    'visit_purpose' => $val->visit_purpose,
                    'duration' => $val->duration,
                    'accomodation' => $val->accomodation,
                    'total_people' => $val->total_people,
                    'stay_days' => $val->stay_days,
                    'arrival_date' => date('Y-m-d', strtotime($val->arrival_date)),
                    'arrival_time' => date('H:i:s A', strtotime($val->arrival_date)),
                    'departure_date' => date('Y-m-d', strtotime($val->departure_date)),
                    'departure_time' => date('H:i:s A', strtotime($val->departure_date)),
                    'created_at' => date('Y-m-d', strtotime($val->created_at)),
                    'created_time' => date('H:i:s A', strtotime($val->created_at)),
                    'status' => AppHelp::status($val->status)['name'],
                    'seva_types' => $val->seva_types,
                    'seva_skills' => $val->seva_skills,
                    'seva_why' => $val->seva_why,
                    'comments' => $val->comments,

                    // Additional fields
                    'reference' => $val->reference,
                    'participated' => $val->participated,
                    'expected' => $val->expected,
                    'specific_learn' => $val->specific_learn,
                    'emobile' => $val->emobile,
                    'relationship' => $val->relationship,
                    'email' => $val->email,
                    'marital' => $val->marital,
                    'education' => $val->education,
                    'occupation' => $val->occupation,
                    'reg_type' => $val->reg_type,
                    'studied' => $val->studied,
                    'part_sadhana' => $val->part_sadhana,
                    'goal_sadhana' => $val->goal_sadhana,
                    'designation' => $val->designation,
                    'zone_center' => $val->zone_center,
                    'sanidhya_before' => $val->sanidhya_before,
                    'sangh_name' => $val->sangh_name,
                    'tap_sadhana' => $val->tap_sadhana,
                    'name_dlaw' => $val->name_dlaw,
                    'name_inlaw' => $val->name_inlaw,
                    'photo_dlaw' => $val->photo_dlaw,
                    'photo_inlaw' => $val->photo_inlaw,
                    'mobile_dlaw' => $val->mobile_dlaw,
                    'mobile_inlaw' => $val->mobile_inlaw,
                    'age_dlaw' => $val->age_dlaw,
                    'age_mlaw' => $val->age_mlaw,
                ];

                $arr[] = $val_;
            }
        }

        return collect($arr);
    }



    // public function map($row): array {

    //     $this->rowCount++;


    //     // Assuming $row['photos'] contains the photo filename stored in the 'storage/app/public/photos' directory

    //     $photo = public_path('register/photo/' . $row['photo']);

    //     if (file_exists($photo) && !is_dir($photo)) {

    //         $name = strtotime($row['arrival_date']);

    //         $drawing = new Drawing();
    //         $drawing->setName($name);
    //         $drawing->setDescription($name);
    //         $drawing->setPath($photo);
    //         $drawing->setHeight(50);
    //         $drawing->setCoordinates('C' . $this->rowCount); // Assuming the photo is in the 6th column
    //         $this->drawings[] = $drawing;
    //     }

    //     return [
    //         $row['id'],
    //         $row['regId'],
    //         '',
    //         $row['name'],
    //         $row['gender'],
    //         $row['age'],
    //         $row['address'],
    //         $row['mobile'],
    //         $row['associtian'],
    //         $row['member'],
    //         $row['agency_name'],
    //         $row['visit_purpose'],
    //         $row['duration'],
    //         $row['accomodation'],
    //         $row['total_people'],
    //         $row['arrival_date'],
    //         $row['departure_date'],
    //     ];
    // }

    public function map($row): array 
    {
        $this->rowCount++;

        // Handle the photo embedding
        $photo = public_path('register/photo/' . $row['photo']);

        if (file_exists($photo) && !is_dir($photo)) {
            $name = strtotime($row['arrival_date']." ".$row['arrival_time']);

            $drawing = new Drawing();
            $drawing->setName($name);
            $drawing->setDescription($name);
            $drawing->setPath($photo);
            $drawing->setResizeProportional(false);
            $drawing->setHeight(140); 
            $drawing->setWidth(125);
            $drawing->setCoordinates('D' . $this->rowCount); // Column C
            $this->drawings[] = $drawing;
        }

        // Doughter in law
        $photo_dlaw = public_path('register/photo/' . $row['photo_dlaw']);

        if (file_exists($photo_dlaw) && !is_dir($photo_dlaw)) {

            $name = strtotime($row['arrival_date']." ".$row['arrival_time'])."DLAW";

            $drawing = new Drawing();
            $drawing->setName($name);
            $drawing->setDescription($name);
            $drawing->setPath($photo_dlaw);
            $drawing->setResizeProportional(false);
            $drawing->setHeight(140); 
            $drawing->setWidth(125);
            $drawing->setCoordinates('AY' . $this->rowCount); // Column AX
            $this->drawings[] = $drawing;
        }

        // Mother in law
        $photo_inlaw = public_path('register/photo/' . $row['photo_inlaw']);

        if (file_exists($photo_inlaw) && !is_dir($photo_inlaw)) {

            $name = strtotime($row['arrival_date']." ".$row['arrival_time'])."INLAW";

            $drawing = new Drawing();
            $drawing->setName($name);
            $drawing->setDescription($name);
            $drawing->setPath($photo_inlaw);
            $drawing->setResizeProportional(false);
            $drawing->setHeight(140); 
            $drawing->setWidth(125);
            $drawing->setCoordinates('AZ' . $this->rowCount); // Column AX
            $this->drawings[] = $drawing;
        }

        return [
            $row['id'],
            $row['event_name'],
            $row['regId'],
            '', // Image placeholder
            $row['name'],
            $row['gender'],
            $row['age'],
            $row['city'],
            $row['address'],
            $row['mobile'],
            $row['association'],
            $row['member'],
            $row['agency_name'],
            $row['visit_purpose'],
            $row['duration'],
            $row['accomodation'],
            $row['total_people'],
            $row['stay_days'],
            $row['arrival_date'],
            $row['arrival_time'],
            $row['departure_date'],
            $row['departure_time'],
            $row['created_at'],
            $row['created_time'],
            $row['status'],
            $row['seva_types'],
            $row['seva_skills'],
            $row['seva_why'],
            $row['comments'],

            // Additional fields
            $row['reference'],
            $row['participated'],
            $row['expected'],
            $row['specific_learn'],
            $row['emobile'],
            $row['relationship'],
            $row['email'],
            $row['marital'],
            $row['education'],
            $row['occupation'],
            $row['reg_type'],
            $row['studied'],
            $row['part_sadhana'],
            $row['goal_sadhana'],
            $row['designation'],
            $row['zone_center'],
            $row['sanidhya_before'],
            $row['sangh_name'],
            $row['tap_sadhana'],
            $row['name_dlaw'],
            $row['name_inlaw'],
            '', // photo placeholder
            '', // photo inlaw
            $row['mobile_dlaw'],
            $row['mobile_inlaw'],
            $row['age_dlaw'],
            $row['age_mlaw'],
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
                // $columns = range('A', 'Z');
                $columns = [];
                for ($i = 'A'; $i !== 'BK'; $i++) {
                    $columns[] = $i;
                }
                foreach ($columns as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setWidth(30);
                }
    
                // Get the length of the data
                $dataLength = $this->rowCount;
    
                // Set row heights for all rows with data plus the heading row
                for ($row = 2; $row <= $dataLength; $row++) {
                    // $event->sheet->getDelegate()->getRowDimension($row)->setRowHeight(40);
                    $event->sheet->getDelegate()->getRowDimension($row)->setRowHeight(110);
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
