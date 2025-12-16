<?php
/**
 * StepIn Solutions venture, an MVC framework
 * Application configuration  file
 *  
 * @package stepOne 
 */

     /* Constants */
     
//     define("SITE_URL","http://".$_SERVER["HTTP_HOST"]);
//     define("ROOT_DIR","C:/wamp/www/stepone");
//     define("LANGUAGE","en");
//     define("HOME_MODULE","home");
//     define("HOME_ACTION","index");
            
            $aConfig[$sAppName] = array(
                                                    'siteUrl' =>'',
                                                    'language'=>'en',
                                                    'homeModule'=>'home',
                                                    'homeAction'=>'index',
                                                    'dbHost'=>'',
                                                    'dbUser'=>'',
                                                    'dbPassword'=>'',
                                                    'dbName'=>'',
                                                    'nPagerLength'=>'',
                                                    'nPerPageRecords'=>'',
                                                    'checkSlug'=>false,
                                                    'ongageLists'=> array(
                                                                            array(
                                                                                'id' => 1111,
                                                                                'name' => 'AGN'
                                                                            ),
                                                                            array(
                                                                                'id' => 222,
                                                                                'name' => 'ALR'
                                                                            ),
                                                                            array(
                                                                                'id' => 333,
                                                                                'name' => 'ARTV'
                                                                            )
                                                                        ),
                                            );
                              

     /* Database Credentials */
//     $sDbHost = "";
//     $sDbUser = "";
//     $sDbPassword = "";
//     $sDbName = "";
//     $nPagerLength = "";
//     $nPerPageRecords = "";
