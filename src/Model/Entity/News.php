<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

class News extends Entity
{
    protected array $_accessible = [
        'title' => true,
        'image_url' => true,   // 👈 allow mass assignment
        'created' => true,
        'modified' => true
    ];
}
