
text/x-generic index.php ( PHP script, ASCII text, with CRLF line terminators )
<?php

 /**
  * StepIn Solutions venture, an MVC framework index file, landing page for the project
  * 
  *
  * @package stepone 
  */
  ob_start();  
  define("INC_DIR_PATH", "../inc");
  $sEnvironment = "dev";
  $sAppName = "inboxmailers_integration";
  $sFilePath = "C:/xampp/htdocs/mark_lop_cross_pollination";
  require("C:/xampp/htdocs/mark_lop_cross_pollination/inc/bootstrap.inc.php");  
  $sModule = $argv[1];
  $sAction = $argv[2];

    
//   $log  = json_encode($argv).PHP_EOL;
//  file_put_contents('/home/inboxmailers/public_html/mark_lop_cross_pollination/web/inboxmailers_integration/log_testcp1.log', $log, FILE_APPEND);


  $sLayoutPath = '';
  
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
                
	}
  }
  else 
  {   
      redirect(getConfig('siteUrl').'/error/page');
  }