<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientFollowUps extends Model
{
    //
    protected $guarded = [];
    public function ContactingType()
    {
        $arr = [
            'Mail' => 'بريد إلكتروني',
            'Call' => 'إتصال هاتفي',
            'InVisit' => 'زياره بمقر الشركة',
            'OutVisit' => 'زياره بمقر العميل',
            'UnitVisit' => 'معاينة للوحدة'
        ];
        if (!isset($arr[$this->contactingType])) {
            return $this->contactingType;
        }
        return $arr[$this->contactingType];
    }
    public function client()
    {
        return $this->belongsTo(Clients::class,'ClientID');
    }
    public function agent()
    {
        return $this->belongsTo(User::class,'UID');
    }
    public function services()
    {
        return $this->belongsToMany(Services::class,'follow_up_services','followup_id','service_id');
    }
    public function projectDetails()
    {
        $html = '';
        if ($this->project_details != '') {
            $html .= '<a href="'.$this->project_details.'" target="_blank" class="btn btn-sm btn-info mt-1 mr-1">';
            $html .= 'وصف المشروع';
            $html .= '</a>';
        }
        return $html;
    }
    public function offerDetails()
    {
        $html = '';
        if ($this->project_offer != '') {
            $html .= '<a href="'.$this->project_offer.'" target="_blank" class="btn btn-sm btn-info mt-1 mr-1">';
            $html .= 'ملف العرض';
            $html .= '</a>';
        }
        return $html;
    }
}
