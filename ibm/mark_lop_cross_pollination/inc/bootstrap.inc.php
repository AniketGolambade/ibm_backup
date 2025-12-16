<?php
/**
 * StepIn Solutions venture, an MVC framework
 * Bootstrap file
 *
 * @package stepOne 
 */
 require("config.inc.php");
 require("functions.inc.php");
 require("constant.inc.php");
 require($sFilePath."/i18n/en.php");
 require($sFilePath."/controllers/".$sAppName."/config/config.inc.php");
 $oUser = new users();
 $oSession = new sessionManager();