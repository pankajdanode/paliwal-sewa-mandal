<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

class AnnualReport extends Entity
{
    protected array $_accessible = [
        'fin_year' => true,
        'description' => true,
        'file_url' => true,
        'created_at' => true,
        'updated_at' => true,
        '*' => true,
        'id' => false
    ];
}
