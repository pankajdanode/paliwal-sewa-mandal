<?php 
namespace App\Controller;

class HelloController extends \Cake\Controller\Controller
{
    public function world()
    {
        return $this->response->withStringBody("Hello, world!");
    }
}
?>