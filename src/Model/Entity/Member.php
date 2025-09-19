<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

class Member extends Entity
{
    protected array $_accessible = [
        'name' => true,
        'designation' => true,
        'image_url' => true,
        'created_at' => true,
        'city' => true,
        'valid_till' => true,
        'is_permanent_member' => true,
        'karyakarini' => true
    ];
}
