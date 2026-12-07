<?php

namespace App\Models;

use CodeIgniter\Model;

class VijetaasEducationCourseModel extends Model
{
    protected $table            = 'vijetaas_education_course';
    protected $primaryKey       = 'Course_Id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'Course_Id',
        'Vijetaas_Stu_Id',
        'Education_Level',
        'Qualification',
        'Specialization',
        'Institution_Name',
        'University_Name',
        'Course_Type',
        'Total_Semesters',
        'Total_Years',
        'Course_Start_Date',
        'Expected_Completion_Date',
        'Actual_Completion_Date',
        'Course_Status',
        'Remarks',
        'Rec_Added_By',
        'Rec_Added_On',
        'Rec_Updated_By',
        'Rec_Last_Updated_On'
    ];
}
