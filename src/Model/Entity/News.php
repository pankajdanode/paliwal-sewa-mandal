<?php
declare(strict_types=1);
namespace App\Model\Entity;

use Cake\ORM\Entity;

class News extends Entity
{
    protected array $_accessible = [
        'title' => true,
        'description' => true,
        'event_date' => true,
        'image_url' => true,   
        'created' => true,
        'modified' => true
    ];
}
