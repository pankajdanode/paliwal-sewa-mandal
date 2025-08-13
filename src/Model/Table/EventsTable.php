<?php 
declare(strict_types=1);
namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\Event\EventInterface;
use Cake\Datasource\EntityInterface;
use Cake\Validation\Validator;

class EventsTable extends Table{
    public function initialize(array $config): void{
        parent::initialize($config);

        $this->setTable('events');
        $this->addBehavior('Timestamp');
    }

    
}


?>