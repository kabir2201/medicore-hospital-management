<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocCaseTypeModel extends Model
{
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'doc_case_type_id');
    }
}
