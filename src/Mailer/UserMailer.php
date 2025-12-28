<?php 

declare(strict_types=1);

namespace App\Mailer;

use Cake\Mailer\Mailer;
use Cake\Core\Configure;

class UserMailer extends Mailer
{
    public function welcome($user){
        $this
            ->setTo($user->email)
            ->setFrom([Configure::read('SERVER_ADMIN') => Configure::read('SITENAME')])
            ->setSubject('पालीवाल सेवा मंडल में आपका स्वागत है')
            ->setEmailFormat('html')
            ->setViewVars(['user' => $user])
            ->viewBuilder()
            ->setTemplate('welcome') // src/templates/email/html/welcome.php
            ->setLayout('general');  // src/templates/layout/email/html/general.php
    }

    public function parichay($user){
        $this
            ->setTo($user->username)
            ->setFrom([Configure::read('SERVER_ADMIN') => Configure::read('SITENAME')])
            ->setSubject('पालीवाल सेवा मंडल में आपका स्वागत है')
            ->setEmailFormat('html')
            ->setViewVars(['user' => $user])
            ->viewBuilder()
            ->setTemplate('parichay') // src/templates/email/html/parichay.php
            ->setLayout('general');  // src/templates/layout/email/html/general.php
    } 

    public function parichaytoadmin($user){
        $this
            ->setTo(Configure::read('SERVER_ADMIN'))
            ->setCc(Configure::read('ADMIN_EMAIL_CC'))
            ->setFrom([Configure::read('SERVER_ADMIN') => Configure::read('SITENAME')])
            ->setSubject('पालीवाल सेवा मंडल में आपका स्वागत है')
            ->setEmailFormat('html')
            ->setViewVars(['user' => $user])
            ->viewBuilder()
            ->setTemplate('parichaytoadmin') // src/templates/email/html/parichay.php
            ->setLayout('general');  // src/templates/layout/email/html/general.php
    }

    public function scholarship($scholarship, $documents, $educations, $recommendations){
        $this
            ->setTo($scholarship->email)
            ->setFrom([Configure::read('SERVER_ADMIN') => Configure::read('SITENAME')])
            ->setSubject('पालीवाल सेवा मंडल में आपका स्वागत है')
            ->setEmailFormat('html')
            ->setViewVars(['scholarship' => $scholarship, 'documents' => $documents, 'educations' => $educations, 'recommendations' => $recommendations])
            ->viewBuilder()
            ->setTemplate('scholarship') // src/templates/email/html/parichay.php
            ->setLayout('general');  // src/templates/layout/email/html/general.php
    } 

    public function scholarshiptoadmin($scholarship, $documents, $educations, $recommendations){
        $this
            ->setTo(Configure::read('SERVER_ADMIN'))
            ->setCc(Configure::read('ADMIN_EMAIL_CC'))
            ->setFrom([Configure::read('SERVER_ADMIN') => Configure::read('SITENAME')])
            ->setSubject('पालीवाल सेवा मंडल में आपका स्वागत है')
            ->setEmailFormat('html')
            ->setViewVars(['scholarship' => $scholarship, 'documents' => $documents, 'educations' => $educations, 'recommendations' => $recommendations])
            ->viewBuilder()
            ->setTemplate('scholarshiptoadmin') // src/templates/email/html/parichay.php
            ->setLayout('general');  // src/templates/layout/email/html/general.php
    }

    public function checkemail($data){
        $this
            ->setTo($data['email'])
            ->setFrom([Configure::read('SERVER_ADMIN') => Configure::read('SITENAME')])
            ->setSubject('पालीवाल सेवा मंडल में आपका स्वागत है')
            ->setEmailFormat('html')
            ->setViewVars(['name' => $data['name']])
            ->viewBuilder()
            ->setTemplate('checkemail') // src/templates/email/html/checkemail.php
            ->setLayout('general');  // src/templates/layout/email/html/general.php
    }
}


?>