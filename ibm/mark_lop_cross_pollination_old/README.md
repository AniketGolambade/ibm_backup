Location : cli/index.php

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
  $sAppName = "reengage";
  require("/home/reengagelop/public_html/mark_lop_cross_pollination/inc/bootstrap.inc.php");  
  $sModule = $argv[1];
  $sAction = $argv[2];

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


Location : web/reengage/index.php also web/sunset_policy/index.php

<?php
 /**
  * StepIn Solutions venture, an MVC framework index file, landing page for the project
  * 
  *
  * @package stepOne 
  */
  ob_start();
  
  $sAppName = "reengage";
  $sEnvironment = "prod";
  require '../index.php';

?>

Location : cli/sunset_policy/index.php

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
  $sAppName = "sunset_policy";
  $sFilePath = "D:/Stepin_Solution/mark_lop_cross_pollination";
  require("../../inc/bootstrap.inc.php");  
  $sModule = $argv[1];
  $sAction = $argv[2];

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