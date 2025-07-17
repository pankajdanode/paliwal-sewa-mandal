<?php 
declare(strict_types=1);
namespace App\Model\Entity;

use Cake\ORM\Entity;
#use Authentication\PasswordHasher\DefaultPasswordHasher;

class Scholarship extends Entity{
    // Optional: also declare $_accessible if you're using form data
    protected array $_accessible = [
        '*' => true,
        'id' => false,
    ];
    


}

?>
