<?php

 /**
  * StepIn Solutions venture, an MVC framework index file, landing page for the project
  * 
  *
  * @package stepone 
  */
  ob_start();  
  define("INC_DIR_PATH", "../inc");
  $sEnvironment = "prod";
  $sAppName = "inboxmailers_integration";
  $sFilePath = "/home/inboxmailers/public_html/mark_lop_cross_pollination";
  require("/home/inboxmailers/public_html/mark_lop_cross_pollination/inc/bootstrap.inc.php");  
  $sModule = $argv[1];
  $sAction = $argv[2];
//   $test= $argv[3];

    
//   $log  = json_encode($argv).PHP_EOL;
//  file_put_contents('/home/inboxmailers/public_html/mark_lop_cross_pollination/web/inboxmailers_integration/log_testcp1.log', $log, FILE_APPEND);


  $sLayoutPath = '';
  
//   $path=getConfig('rootDir');
//     file_put_contents($path . '/ibm_logs/ibm_test_' . date('Y-m-d') . '.txt', 'ibm received body : ' . $sAction . ' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);

                
  if(file_exists(getconfig('rootDir')."/controllers/".$sAppName."/modules/".$sModule."/controller.php"))
  {   
       require(getconfig('rootDir')."/controllers/".$sAppName."/modules/".$sModule."/controller.php");
        
	$oMainController = eval("return new ".$sModule."Controller();");
	if(method_exists($oMainController,'call'.$sAction))
	{
            if($oMainController->aLayout[$sAction])
            {               
                require(getconfig('rootDir')."/controllers/".$sAppName."/templates/".$sLayoutPath.$oMainController->aLayout[$sAction].".layout.php");
            }
            else
            {
                eval('$oMainController->call'.$sAction.'();');
            }
            // $path=getConfig('rootDir');
            // file_put_contents($path . '/ibm_logs/ibm_test_' . date('Y-m-d') . '.txt', 'ibm received body : ' . $sAction . ' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                
	}
  }
  else 
  {   
      redirect(getConfig('siteUrl').'/error/page');
  }