<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.8
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

/*
 * This file is loaded by your src/Application.php bootstrap method.
 * Feel free to extend/extract parts of the bootstrap process into your own files
 * to suit your needs/preferences.
 */

/*
 * Configure paths required to find CakePHP + general filepath constants
 */
require __DIR__ . DIRECTORY_SEPARATOR . 'paths.php';

/*
 * Bootstrap CakePHP
 * Currently all this does is initialize the router (without loading your routes)
 */
require CORE_PATH . 'config' . DS . 'bootstrap.php';

use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Core\Configure\Engine\PhpConfig;
use Cake\Datasource\ConnectionManager;
use Cake\Error\ErrorTrap;
use Cake\Error\ExceptionTrap;
use Cake\Http\ServerRequest;
use Cake\Log\Log;
use Cake\Mailer\Mailer;
use Cake\Mailer\TransportFactory;
use Cake\Routing\Router;
use Cake\Utility\Security;

/*
 * Load global functions for collections, translations, debugging etc.
 */
require CAKE . 'functions.php';

/*
 * See https://github.com/josegonzalez/php-dotenv for API details.
 *
 * Uncomment block of code below if you want to use `.env` file during development.
 * You should copy `config/.env.example` to `config/.env` and set/modify the
 * variables as required.
 *
 * The purpose of the .env file is to emulate the presence of the environment
 * variables like they would be present in production.
 *
 * If you use .env files, be careful to not commit them to source control to avoid
 * security risks. See https://github.com/josegonzalez/php-dotenv#general-security-information
 * for more information for recommended practices.
*/
// if (!env('APP_NAME') && file_exists(CONFIG . '.env')) {
//     $dotenv = new \josegonzalez\Dotenv\Loader([CONFIG . '.env']);
//     $dotenv->parse()
//         ->putenv()
//         ->toEnv()
//         ->toServer();
// }

/*
 * Initializes default Config store and loads the main configuration file (app.php)
 *
 * CakePHP contains 2 configuration files after project creation:
 * - `config/app.php` for the default application configuration.
 * - `config/app_local.php` for environment specific configuration.
 */
try {
    Configure::config('default', new PhpConfig());
    Configure::load('app', 'default', false);
} catch (\Exception $e) {
    exit($e->getMessage() . "\n");
}

/*
 * Load an environment local configuration file to provide overrides to your configuration.
 * Notice: For security reasons app_local.php **should not** be included in your git repo.
 */
if (file_exists(CONFIG . 'app_local.php')) {
    Configure::load('app_local', 'default');
}

/*
 * When debug = true the metadata cache should only last for a short time.
 */
if (Configure::read('debug')) {
    Configure::write('Cache._cake_model_.duration', '+2 minutes');
    Configure::write('Cache._cake_translations_.duration', '+2 minutes');
}

/*
 * Set the default server timezone. Using UTC makes time calculations / conversions easier.
 * Check https://php.net/manual/en/timezones.php for list of valid timezone strings.
 */
date_default_timezone_set(Configure::read('App.defaultTimezone'));

/*
 * Configure the mbstring extension to use the correct encoding.
 */
mb_internal_encoding(Configure::read('App.encoding'));

/*
 * Set the default locale. This controls how dates, number and currency is
 * formatted and sets the default language to use for translations.
 */
ini_set('intl.default_locale', Configure::read('App.defaultLocale'));

/*
 * Register application error and exception handlers.
 */
(new ErrorTrap(Configure::read('Error')))->register();
(new ExceptionTrap(Configure::read('Error')))->register();

/*
 * CLI/Command specific configuration.
 */
if (PHP_SAPI === 'cli') {
    // Set the fullBaseUrl to allow URLs to be generated in commands.
    // This is useful when sending email from commands.
    // Configure::write('App.fullBaseUrl', php_uname('n'));

    // Set logs to different files so they don't have permission conflicts.
    if (Configure::check('Log.debug')) {
        Configure::write('Log.debug.file', 'cli-debug');
    }
    if (Configure::check('Log.error')) {
        Configure::write('Log.error.file', 'cli-error');
    }
}

/*
 * Set the full base URL.
 * This URL is used as the base of all absolute links.
 * Can be very useful for CLI/Commandline applications.
 */
$fullBaseUrl = Configure::read('App.fullBaseUrl');
if (!$fullBaseUrl) {
    /*
     * When using proxies or load balancers, SSL/TLS connections might
     * get terminated before reaching the server. If you trust the proxy,
     * you can enable `$trustProxy` to rely on the `X-Forwarded-Proto`
     * header to determine whether to generate URLs using `https`.
     *
     * See also https://book.cakephp.org/5/en/controllers/request-response.html#trusting-proxy-headers
     */
    $trustProxy = false;

    $s = null;
    if (env('HTTPS') || ($trustProxy && env('HTTP_X_FORWARDED_PROTO') === 'https')) {
        $s = 's';
    }

    $httpHost = env('HTTP_HOST');
    if ($httpHost) {
        $fullBaseUrl = 'http' . $s . '://' . $httpHost;
    }
    unset($httpHost, $s);
}
if ($fullBaseUrl) {
    Router::fullBaseUrl($fullBaseUrl);
}
unset($fullBaseUrl);

/*
 * Apply the loaded configuration settings to their respective systems.
 * This will also remove the loaded config data from memory.
 */
Cache::setConfig(Configure::consume('Cache'));
ConnectionManager::setConfig(Configure::consume('Datasources'));
TransportFactory::setConfig(Configure::consume('EmailTransport'));
Mailer::setConfig(Configure::consume('Email'));
Log::setConfig(Configure::consume('Log'));
Security::setSalt(Configure::consume('Security.salt'));

/*
 * Setup detectors for mobile and tablet.
 * If you don't use these checks you can safely remove this code
 * and the mobiledetect package from composer.json.
 */
ServerRequest::addDetector('mobile', function ($request) {
    $detector = new \Detection\MobileDetect();

    return $detector->isMobile();
});
ServerRequest::addDetector('tablet', function ($request) {
    $detector = new \Detection\MobileDetect();

    return $detector->isTablet();
});

/*
 * You can enable default locale format parsing by adding calls
 * to `useLocaleParser()`. This enables the automatic conversion of
 * locale specific date formats when processing request data. For details see
 * @link https://book.cakephp.org/5/en/core-libraries/internationalization-and-localization.html#parsing-localized-datetime-data
 */
// \Cake\Database\TypeFactory::build('time')->useLocaleParser();
// \Cake\Database\TypeFactory::build('date')->useLocaleParser();
// \Cake\Database\TypeFactory::build('datetime')->useLocaleParser();
// \Cake\Database\TypeFactory::build('timestamp')->useLocaleParser();
// \Cake\Database\TypeFactory::build('datetimefractional')->useLocaleParser();
// \Cake\Database\TypeFactory::build('timestampfractional')->useLocaleParser();
// \Cake\Database\TypeFactory::build('datetimetimezone')->useLocaleParser();
// \Cake\Database\TypeFactory::build('timestamptimezone')->useLocaleParser();

/*
 * Custom Inflector rules, can be set to correctly pluralize or singularize
 * table, model, controller names or whatever other string is passed to the
 * inflection functions.
 */
// \Cake\Utility\Inflector::rules('plural', ['/^(inflect)or$/i' => '\1ables']);
// \Cake\Utility\Inflector::rules('irregular', ['red' => 'redlings']);
// \Cake\Utility\Inflector::rules('uninflected', ['dontinflectme']);

// set a custom date and time format
// see https://book.cakephp.org/5/en/core-libraries/time.html#setting-the-default-locale-and-format-string
// and https://unicode-org.github.io/icu/userguide/format_parse/datetime/#datetime-format-syntax
// \Cake\I18n\Date::setToStringFormat('dd.MM.yyyy');
// \Cake\I18n\Time::setToStringFormat('dd.MM.yyyy HH:mm');

$host = env('HTTP_HOST');
Configure::write('SITENAME', 'पालीवाल सेवा मंडल'); //$SITENAME = Configure::read('SITENAME');
Configure::write('SITENAME_MAR', 'पालीवाल सेवा मंडल'); //$SITENAME = Configure::read('SITENAME');
Configure::write('TAGLINE', 'Connecting People'); //$TAGLINE = Configure::read('TAGLINE');
Configure::write('SERVER_SITE_NAME', 'पालीवाल सेवा मंडल'); //$SERVER_SITE_NAME = Configure::read('SERVER_SITE_NAME');
Configure::write('SERVER_HOST', $host);

//Configure::write('SERVER_HOST', $_SERVER['HTTP_HOST']);

// Dev Server - https://dev.paliwalsewamandal.com/
/* Configure::write('DOMAIN', 'dev.paliwalsewamandal.com');
Configure::write('SITEURL', "http://".$host.'/');
Configure::write('SERVER_ADMIN', 'info@paliwalsewamandal.com'); */


// Live Server - https://www.paliwalsewamandal.com/
Configure::write('DOMAIN', 'paliwalsewamandal.com');
Configure::write('SITEURL', "https://".$host.'/');
//define('SERVER_ADMIN', 'info@paliwalsewamandal.com');
Configure::write('SERVER_ADMIN', 'info@paliwalsewamandal.com');
Configure::write('ADMIN_CONTACT', '0712-2522494 / 2521943');
Configure::write('ADMIN_CONTACT_MOBILE', '+91 8265064136');
Configure::write('ADMIN_EMAIL_CC', ['paliwal9999@yahoo.co.in']); // paliwal9999@yahoo.co.in pankajdanode@gmail.com


//SEO Default meta tags.
Configure::write('META_TITLE', 'Paliwal Sewa Mandal | Community Service & Cultural Organization');
Configure::write('META_DESC', 'Paliwal Sewa Mandal is dedicated to promoting social welfare, cultural heritage, and community development among the Paliwal community. Join us in preserving traditions and serving society.');
Configure::write('META_KEY', 'Paliwal Sewa Mandal, Paliwal community, community service, cultural organization, social welfare, Paliwal events, community development, Indian heritage, non-profit organization, cultural preservation');

//STATIC Globl START.
Configure::write('marital_statuses', ['अविवाहित'=>'अविवाहित', 'विवाहित'=>'विवाहित', 'तलाकशुदा'=>'तलाकशुदा', 'अन्य(विधवा/विधुर)'=>'अन्य ( विधवा / विधुर )']);
Configure::write('gender', ['पुरुष'=>'पुरुष', 'महिला'=>'महिला', 'अन्य'=>'अन्य']);

Configure::write('states', [
    'आंध्र प्रदेश' => 'आंध्र प्रदेश', 'अरुणाचल प्रदेश' => 'अरुणाचल प्रदेश', 'असम' => 'असम', 'बिहार' => 'बिहार', 'छत्तीसगढ़' => 'छत्तीसगढ़', 'गोवा' => 'गोवा', 'गुजरात' => 'गुजरात', 'हरियाणा' => 'हरियाणा', 'हिमाचल प्रदेश' => 'हिमाचल प्रदेश', 'झारखंड' => 'झारखंड', 'कर्नाटक' => 'कर्नाटक', 'केरल' => 'केरल', 'मध्य प्रदेश' => 'मध्य प्रदेश', 'महाराष्ट्र' => 'महाराष्ट्र', 'मणिपुर' => 'मणिपुर', 'मेघालय' => 'मेघालय', 'मिज़ोरम' => 'मिज़ोरम', 'नगालैंड' => 'नगालैंड', 'ओडिशा' => 'ओडिशा', 'पंजाब' => 'पंजाब', 'राजस्थान' => 'राजस्थान', 'सिक्किम' => 'सिक्किम', 'तमिलनाडु' => 'तमिलनाडु', 'तेलंगाना' => 'तेलंगाना', 'त्रिपुरा' => 'त्रिपुरा', 'उत्तर प्रदेश' => 'उत्तर प्रदेश', 'उत्तराखंड' => 'उत्तराखंड', 'पश्चिम बंगाल' => 'पश्चिम बंगाल', 'अंडमान और निकोबार द्वीपसमूह' => 'अंडमान और निकोबार द्वीपसमूह', 'चंडीगढ़' => 'चंडीगढ़', 'दादरा और नगर हवेली और दमन और दीव' => 'दादरा और नगर हवेली और दमन और दीव', 'दिल्ली' => 'दिल्ली', 'जम्मू और कश्मीर' => 'जम्मू और कश्मीर', 'लद्दाख' => 'लद्दाख', 'लक्षद्वीप' => 'लक्षद्वीप', 'पुदुचेरी' => 'पुदुचेरी'
]);
Configure::write('gotras', [
    'वशिष्ठ' => 'वशिष्ठ', 'पराशर' => 'पराशर', 'गर्ग' => 'गर्ग', 'मुदगल' => 'मुदगल', 'उपमन्यु' => 'उपमन्यु', 'जातुकर्ण' => 'जातुकर्ण', 'कोडिन्य' => 'कोडिन्य', 'शांडिल्य' => 'शांडिल्य', 'भारद्वाज' => 'भारद्वाज', 'वामदेव' => 'वामदेव', 'वैण्य' => 'वैण्य', 'कौशिक' => 'कौशिक'
]);

Configure::write('upjatis', [
    'वशिष्ठ'=>[
        'मुंधा'=>'मुंधा', 
        'रत्ता'=>'रत्ता', 
        'खीवल'=>'खीवल', 
        'भर्मा'=>'भर्मा', 
        'मुलदे'=>'मुलदे', 
        'आसदे'=>'आसदे'
    ],
    'पराशर'=>[
        'पुनंद'=>'पुनंद', 
        'सोमेरी'=>'सोमेरी', 
        'सांधु'=>'सांधु', 
        'माधो'=>'माधो', 
        'बीसल'=>'बीसल', 
        'चौधरी'=>'चौधरी',
        'बग्धन'=>'बग्धन', 
        'राणा'=>'राणा', 
        'खीडा'=>'खीडा'
    ],
    'गर्ग'=>[
        'हरजाल'=>'हरजाल', 
        'छीरक'=>'छीरक', 
        'बुणीया'=>'बुणीया', 
        'जस्सू'=>'जस्सू', 
        'जगिया'=>'जगिया', 
        'जाजीया'=>'जाजीया',
        'जगा'=>'जगा', 
        'कबरा'=>'कबरा', 
        'जेजल'=>'जेजल',
        'ढुलिया'=>'ढुलिया'
    ],
    'मुदगल'=>[
        'धामट'=>'धामट', 
        'भायल'=>'भायल', 
        'कुलधर'=>'कुलधर', 
        'पित्थड'=>'पित्थड', 
        'चंदन'=>'चंदन', 
        'सारण'=>'सारण',
        'तेजड'=>'तेजड', 
        'बुट्टर'=>'बुट्टर', 
        'देढा'=>'देढा',
        'धुल्या'=>'धुल्या',
        'दामोदर'=>'दामोदर',
        'गुरेरीया'=>'गुरेरीया',
        'माकल'=>'माकल',
        'निभया'=>'निभया',
        'रीध्दु'=>'रीध्दु'
    ],
    'उपमन्यु'=>['सुहाम'=>'सुहाम'],
    'जातुकर्ण'=>['ठोमा'=>'ठोमा', 'ढियां'=>'ढियां'],
    'कोडिन्य'=>['जाणड'=>'जाणड'],
    'शांडिल्य'=>['सुरा'=>'सुरा'],
    'भारद्वाज'=>['जोशी'=>'जोशी', 'भट्ट'=>'भट्ट'],
    'वामदेव'=>['अस्तिक'=>'अस्तिक'],
    'वैण्य'=>['गंगं:'=>'गंगं:'],
    'कौशिक'=>['पंड्या'=>'पंड्या', 'उपाध्याय'=>'उपाध्याय']
]);


Configure::write('reletions', [
    'पिता' => 'पिता', 'माता' => 'माता', 'पत्नी' => 'पत्नी', 'पुत्र' => 'पुत्र', 'पुत्री' => 'पुत्री', 'भाई' => 'भाई', 'बहन' => 'बहन', 'पौत्र(पोता)' => 'पौत्र(पोता)', 'पौत्री(पोती)' => 'पौत्री(पोती)']);

Configure::write('marital_titles', [
    'पिता'=>['title_1'=>'दादाजी का पुरा नाम', 'title_2'=>'', 'title_3'=>''],
    'माता'=>[
        'title_1'=>'माताजी के पिता का पुरा नाम', 
        'title_2'=>'माताजी के पिता का पुरा पता', 
        'title_3'=>'', 
    ],
    'पत्नी'=>[
        'title_1'=>'पत्नी(मायका) के पिता का पुरा नाम', 
        'title_2'=>'पत्नी(मायका) के पिता का पुरा पता', 
        'title_3'=>'', 
    ],
    'पुत्र'=>[
        'title_1'=>'पुत्र कि पत्नी का पुरा नाम', 
        'title_2'=>'पुत्र कि पत्नी के पिता का पुरा नाम व पता', 
        'title_3'=>'', 
    ],
    'पुत्री'=>[
        'title_1'=>'पुत्री के ससराल का पुरा नाम', 
        'title_2'=>'पुत्री के ससराल का पुरा पता', 
        'title_3'=>'', 
    ],
    'भाई'=>[
        'title_1'=>'भाई कि पत्नी का पुरा नाम', 
        'title_2'=>'भाई कि पत्नी के मायके का पुरा नाम व पता', 
        'title_3'=>'', 
    ],
    'बहन'=>[
        'title_1'=>'बहन के ससराल का पुरा नाम', 
        'title_2'=>'बहन के ससराल का पुरा पता', 
        'title_3'=>'', 
    ],
    'पौत्र(पोता)'=>[
        'title_1'=>'पौत्र(पोता) कि पत्नी का पुरा नाम', 
        'title_2'=>'पौत्र(पोता) कि पत्नी के पिता का पुरा नाम व पता', 
        'title_3'=>'', 
    ],
    'पौत्री(पोती)'=>[
        'title_1'=>'पौत्री(पोती) के ससराल का पुरा नाम', 
        'title_2'=>'पौत्री(पोती) के ससराल का पुरा पता', 
        'title_3'=>'', 
    ],
]);

Configure::write('blood_groups', array('A+'=>'A+', 'A−'=>'A−', 'B+'=>'B+', 'B−'=>'B−', 'AB+'=>'AB+', 'AB−'=>'AB−', 'O+'=>'O+', 'O−'=>'O−'));

Configure::write('education_level', array('10वीं (दसवीं)'=>'10वीं (दसवीं)', '12वीं (बारहवीं)'=>'12वीं (बारहवीं)', 'डिप्लोमा'=>'डिप्लोमा', 'स्नातक (डिग्री)'=>'स्नातक (डिग्री)', 'स्नातकोत्तर (पीजी)'=>'स्नातकोत्तर (पीजी)', 'आई.टी.आई.'=>'आई.टी.आई.', 'पॉलीटेक्निक'=>'पॉलीटेक्निक'));
Configure::write('study_mode', array('वार्षिक (Annual)'=>'वार्षिक (Annual)', 'सेमेस्टर(Semester) / अर्धवार्षिक'=>'सेमेस्टर(Semester) / अर्धवार्षिक'));
Configure::write('semester', array('सेमेस्टर 1'=>'सेमेस्टर 1', 'सेमेस्टर 2'=>'सेमेस्टर 2', 'सेमेस्टर 3'=>'सेमेस्टर 3', 'सेमेस्टर 4'=>'सेमेस्टर 4', 'सेमेस्टर 5'=>'सेमेस्टर 5', 'सेमेस्टर 6'=>'सेमेस्टर 6', 'सेमेस्टर 7'=>'सेमेस्टर 7', 'सेमेस्टर 8'=>'सेमेस्टर 8'));
Configure::write('executive_member_types', array('1'=>'Present Members', '2'=>'1965 To 2025', '3'=>'Life Time Members'));
    

define('SALTID', 'wmtSDFAb50Xne91w8s71Qc9T');  
define('THEMECOLOR', 'bluegray');
define('THEMECOLORCODE', '#607D8B'); 
define('CURRENCY', '£');
// URL Id encrypt decrypt keys and method
define('SecretKey', '1q5c9t'); 
define('SecretIV', 'ab5x0'); 
define('EncryptMethod', 'AES-256-CBC');