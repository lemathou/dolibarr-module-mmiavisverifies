<?php

// Parametres du module. Source unique pour le setup et l'activation.
$arrayofparameters = array(
	'MMIAVISVERIFIES_FILTER_O_PRESTA'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMIAVISVERIFIES_FILTER_P_PRESTA_ACTIF'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMIAVISVERIFIES_FILTER_C_ARTISAN'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMIAVISVERIFIES_DELAI'=>array('type'=>'date','enabled'=>1),
	'MMIAVISVERIFIES_FTP_PROD_TEST'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMIAVISVERIFIES_FTP_PROD_HOSTNAME'=>array('type'=>'string','enabled'=>1),
	'MMIAVISVERIFIES_FTP_PROD_USERNAME'=>array('type'=>'string','enabled'=>1),
	'MMIAVISVERIFIES_FTP_PROD_PASSWORD'=>array('type'=>'securekey','enabled'=>1),
	'MMIAVISVERIFIES_FTP_TEST_HOSTNAME'=>array('type'=>'string','enabled'=>1),
	'MMIAVISVERIFIES_FTP_TEST_USERNAME'=>array('type'=>'string','enabled'=>1),
	'MMIAVISVERIFIES_FTP_TEST_PASSWORD'=>array('type'=>'securekey','enabled'=>1),
	//'MMIAVISVERIFIES_MYPARAM1'=>array('type'=>'string', 'css'=>'minwidth500' ,'enabled'=>1),
	//'MMIAVISVERIFIES_MYPARAM2'=>array('type'=>'textarea','enabled'=>1),
	//'MMIAVISVERIFIES_MYPARAM3'=>array('type'=>'category:'.Categorie::TYPE_CUSTOMER, 'enabled'=>1),
	//'MMIAVISVERIFIES_MYPARAM4'=>array('type'=>'emailtemplate:thirdparty', 'enabled'=>1),
	//'MMIAVISVERIFIES_MYPARAM5'=>array('type'=>'yesno', 'enabled'=>1),
	//'MMIAVISVERIFIES_MYPARAM5'=>array('type'=>'thirdparty_type', 'enabled'=>1),
	//'MMIAVISVERIFIES_MYPARAM6'=>array('type'=>'securekey', 'enabled'=>1),
	//'MMIAVISVERIFIES_MYPARAM7'=>array('type'=>'product', 'enabled'=>1),
);
