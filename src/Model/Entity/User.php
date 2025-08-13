<?php 
declare(strict_types=1);
namespace App\Model\Entity;

use Cake\ORM\Entity;
use Authentication\PasswordHasher\DefaultPasswordHasher;

class User extends Entity
{
    
    protected array $_hidden = [
        'password',
    ];
    

    // Optional: also declare $_accessible if you're using form data
    protected array $_accessible = [
        '*' => true,
        'id' => false,
    ];

    protected array $_virtual = ['confirm_password'];

   protected function _setPassword(?string $password): ?string
    {
        if (!empty($password)) {
            return (new DefaultPasswordHasher())->hash($password);
        }
        return null;
    }

}

?>
