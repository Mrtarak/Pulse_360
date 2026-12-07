<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentPromotionHistoryModel extends Model
{
    protected $table = 'student_promotion_history';

    protected $primaryKey = 'Promotion_Id';

    protected $returnType = 'array';

    protected $useAutoIncrement = false;

    protected $useTimestamps = false;

    protected $allowedFields = [
        'Promotion_Id',
        'Student_Id',
        'Program_Id',
        'Center_Id',
        'From_Batch_Id',
        'To_Batch_Id',
        'From_Class',
        'To_Class',
        'Promotion_Date',
        'Promoted_By',
        'Rec_Added_On'
    ];
}
