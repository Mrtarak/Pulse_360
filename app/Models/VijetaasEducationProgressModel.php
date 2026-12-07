<?php

namespace App\Models;

use CodeIgniter\Model;

class VijetaasEducationProgressModel extends Model
{
    protected $table            = 'vijetaas_education_progress';
    protected $primaryKey       = 'Progress_Id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'Progress_Id',
        'Course_Id',
        'Record_Type',
        'Academic_Year',
        'Period_Number',
        'Total_Marks',
        'Obtained_Marks',
        'Percentage',
        'Result_Status',
        'Result_Date',
        'Result_Document_URL',
        'Remarks',
        'Rec_Added_By',
        'Rec_Added_On',
        'Rec_Updated_By',
        'Rec_Last_Updated_On'
    ];
}
