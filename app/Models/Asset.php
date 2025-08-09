<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function account()
    {
        return $this->hasOne(AccountTree::class,'linked_id')->where('type', 'assets');
    }
    function branch() {
        return $this->belongsTo(Branches::class,'branch_id');
    }
    function operations() {
        return $this->hasMany(Operation::class,'linked_id')->whereIn('type', ['assets_new','assets_depreciation_installment']);
    }

    public function depreciationInstallments()
    {
        return $this->hasMany(AssetDepreciationInstallments::class, 'asset_id');
    }

}
