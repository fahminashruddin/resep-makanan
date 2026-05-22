<?php

namespace App\Models;

use CodeIgniter\Model;

class SearchHistoryModel extends Model
{
    protected $table            = 'search_histories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'keyword',
        'result_count',
        'created_at',
    ];
    protected $useTimestamps = false;
    protected $createdField   = 'created_at';

    public function insert($row = null, bool $returnID = true)
    {
        if (is_array($row) && ! isset($row['created_at'])) {
            $row['created_at'] = date('Y-m-d H:i:s');
        }

        return parent::insert($row, $returnID);
    }
}
