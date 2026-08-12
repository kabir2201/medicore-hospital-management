<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'doc_case_type_id',
        'doctor_id',
        'name',
        'phone',
        'email',
        'age',
        'gender',
        'preferred_date',
        'message',
        'status',
        'scheduled_time',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function caseType()
    {
        return $this->belongsTo(DocCaseTypeModel::class, 'doc_case_type_id');
    }
}
