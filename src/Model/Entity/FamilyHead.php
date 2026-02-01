<?php 
declare(strict_types=1);
namespace App\Model\Entity;

use Cake\ORM\Entity;

class FamilyHead extends Entity
{
    protected array $_accessible = [
        '*' => true,
        'id' => false, // or true if you allow id to be mass assigned
    ];

    protected $_casts = [
        'dob' => 'date',
    ];

    
}

?>
