<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Contact Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string|null $phone2
 * @property string|null $email
 * @property string $country_code
 * @property string|null $contact_information
 * @property bool $is_active
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 */
class Contact extends Entity
{
    protected array $_accessible = [
        'name' => true,
        'phone' => true,
        'phone2' => true,
        'email' => true,
        'country_code' => true,
        'contact_information' => true,
        'is_active' => true,
        'created' => true,
        'modified' => true,
    ];
}
