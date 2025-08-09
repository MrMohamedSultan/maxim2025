<?php

namespace App\Imports;

use App\Attendance;
use App\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Auth;

class AttendanceImport implements ToModel ,WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if ($row != '') {
            if (is_numeric($row['datetime'])) {
                $UNIX_DATE = ($row['datetime'] - 25569) * 86400;
                $day = gmdate("l d F Y", $UNIX_DATE);
                $time = gmdate("H:i:s", $UNIX_DATE);
            } else {
                $day = date("l d F Y", strtotime($row['datetime']));
                // $day = date($year.'-'.$month.'-'.$i);
                $time = date("H:i:s", strtotime($row['datetime']));
            }
            
            //duplicated attendance
            $DA = Attendance::where('zk_id',$row['no'])->where('Date',$day)->first();
            if ($DA == '') {
                return new Attendance([
                    //
                    'Uid' => Auth::user()->id,
                    'user_id' => User::where('zk_id', $row['no'])->first()!= '' ?  User::where('zk_id', $row['no'])->first()->id : null,
                    'zk_id' => $row['no'],
                    'Date' => $day,
                    'CheckIn' => $time,
                    'CheckOut' => NULL,
                    'late' => NULL,
                    'OverTime' => NULL
                ]);
            } else {
                $DA->update([
                    'CheckOut' => $time,
                ]);
                return $DA;
            }
        }
    }

    public function headingRow(): int
    {
        return 1;
    }
}
