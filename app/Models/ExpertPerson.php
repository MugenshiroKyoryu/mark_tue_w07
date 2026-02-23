<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpertPerson extends Model
{
    //
    protected $table = "expert_person";
    protected $fillable = [
    'fname',
    'lname',
    'description',
    'community_id',
];

/**
     * ความสัมพันธ์: ผู้เชี่ยวชาญ 1 คน อยู่ใน 1 ชุมชน
     */
    public function community(): BelongsTo
{
    return $this->belongsTo(Communities::class, 'community_id');
}

}
