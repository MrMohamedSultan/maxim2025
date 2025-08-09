<?php
    $monthDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
?>
<div class="modal fade text-md-start" id="attendance" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-edit-user">
        <div class="modal-content">
            <div class="modal-header bg-transparent">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-50">
                <div class="table-responsive">
                    <table class="table table-bordered mb-2">
                        <thead class="table-dark">
                            <tr>
                                <th width="150px">{{trans('common.date')}}</th>
                                <th class="text-center">{{trans('common.attendIn')}}</th>
                                <th class="text-center">{{trans('common.attendInLate')}}</th>
                                <th class="text-center">{{trans('common.attendOut')}}</th>
                                <th class="text-center">{{trans('common.attendOutEarly')}}</th>
                                <th class="text-center">{{trans('common.attendOutLate')}}</th>
                                <th class="text-center">
                                    إذن انصراف مؤقت
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i=1; $i<=$monthDays; $i++)
                                <?php
                                    $day = date('D',strtotime($year.'-'.$month.'-'.$i));
                                    if ($day == 'Fri') {
                                        $style = 'style="background-color: #de9797;"';
                                    } else {
                                        $style = '';
                                    }
                                    $status = '';
                                    $this_day_vacation = App\Models\AttendanceVacations::where('from',date('Y-m-d',strtotime($year.'-'.$month.'-'.$i)))
                                                                                    ->where('EmployeeID',$user->id)->first();
                                    if ($this_day_vacation != '') {
                                        $status = 'إجازة: ';
                                        $status .= $this_day_vacation['reason'] != '' ? $this_day_vacation['reason'] : '-';
                                    }
                                    $this_day_permission_early = App\Models\AttendancePermissions::where('day',date('Y-m-d',strtotime($year.'-'.$month.'-'.$i)))
                                                                                    ->where('EmployeeID',$user->id)->where('type','early')->first();
                                    $this_day_permission_late = App\Models\AttendancePermissions::where('day',date('Y-m-d',strtotime($year.'-'.$month.'-'.$i)))
                                                                                    ->where('EmployeeID',$user->id)->where('type','late')->first();

                                ?>
                                <tr {!!$style!!}>
                                    <td class="text-nowrap">

                                        {{getArabicDate($i.'-'.$month.'-'.$year)}}
                                    </td>
                                    @if ($status != '')
                                        <td class="text-center" colspan="5">
                                            {{$status}}
                                        </td>
                                    @else
                                        <td class="text-center">
                                            {{$user->todayAttendance($year.'-'.$month.'-'.$i)->CheckIn ?? '-'}}
                                        </td>
                                        <td class="text-center">
                                            {{$user->todayAttendance($year.'-'.$month.'-'.$i)->late ?? '-'}}
                                            @if ($this_day_permission_late != '')
                                                <br>
                                                <small class="text-danger">(إذن تأخير {{$this_day_permission_late['hours']}} ساعة: {!!$this_day_permission_late['reason']!!})</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{$user->todayAttendance($year.'-'.$month.'-'.$i)->CheckOut ?? '-'}}
                                        </td>
                                        <td class="text-center">
                                            {{$user->todayAttendance($year.'-'.$month.'-'.$i) != '' ? $user->todayAttendance($year.'-'.$month.'-'.$i)->earlyOutCalculator() : '-'}} دقيقة
                                            @if ($this_day_permission_early != '')
                                                <br>
                                                <small class="text-danger">(إذن إنصراف {{$this_day_permission_early['hours']}} ساعة: {!!$this_day_permission_early['reason']!!})</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{$user->todayAttendance($year.'-'.$month.'-'.$i)->OverTime ?? '-'}} دقيقة
                                        </td>
                                        <td class="text-center">
                                            <?php
                                                $today_permission = $user->attendancePermissions()->where('type','temporaryDismissal')->where('day',$year.'-'.$month.'-'.$i)->first();
                                                if ($today_permission != '') {
                                                    echo 'إذن لمدة: '.$today_permission->hours.' :ساعة بسبب '.$today_permission->reason;
                                                } else {
                                                    echo '-';
                                                }

                                            ?>
                                        </td>
                                    @endif
                                </tr>
                            @endfor
                            <tr>
                                <td>
                                    {{trans('common.totals')}}
                                </td>
                                <td class="text-center">
                                    -
                                </td>
                                <td class="text-center">
                                    {{$user->monthAttendanceStats($month,$year)['late']}}
                                </td>
                                <td class="text-center">
                                    -
                                </td>
                                <td class="text-center">
                                    {{$user->monthAttendanceStats($month,$year)['earlyCheckOut']}}
                                </td>
                                <td class="text-center">
                                    {{$user->monthAttendanceStats($month,$year)['overTime']}}
                                </td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
