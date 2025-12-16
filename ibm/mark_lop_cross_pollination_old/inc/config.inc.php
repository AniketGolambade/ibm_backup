<?php
/**
 * StepIn Solutions venture, an MVC framework
 * configuration  file
 *
 * @package stepOne 
 */

     /* Constants */
     
$aConfig['common']['dev'] = array(
                            'siteUrl' => 'http://reengage.in',
                            'rootDir' => 'D:/Mark/mark_lop_cross_pollination',
                            'language'=>'en',
                            'homeModule'=>'campaigns',
                            'homeAction'=>'index',
                            'loginModule'=>'users',
                            'loginAction'=>'login',
                            'dbHost'=>'localhost',
                            'dbUser'=>'root',
                            'dbPassword'=>'',
                            'dbName'=>'reengage',
                            'nPagerLength'=>'',
                            'nPerPageRecords'=>'',
                            'sSessionName'=>'userSession',
                            'routerClassName' => 'routers',
                            'dtDateTime' => "Y-m-d H:i:s",
                            'checkSlug'=>false,
                            'ongage_welcome_email_name'=> 'Reengage Welcome Email',
                            'ongageLists'=> array(
                                                '143438'=>array(
                                                                'id' => 143438,
                                                                'name' => 'Test List',
                                                                'segment_id' => 1086553238 
                                                            ),
                                                '141004'=>array(
                                                                'id' => 141004,
                                                                'name' => 'AE',
                                                                'segment_id' => 1086467538
                                                            ),
                                                '45700'=> array(
                                                                'id' => 45700,
                                                                'name' => 'AGN',
                                                                'segment_id'=> 1086473205
                                                            ),
                                                '33877'=> array(
                                                                'id' => 33877,
                                                                'name' => 'ALR',
                                                                'segment_id'=> 1086467669
                                                            ),
                                                '118305'=>array(
                                                                'id' => 118305,
                                                                'name' => 'ARTV',
                                                                'segment_id'=> 1086467711
                                                            ),
                                                '140999'=>array(
                                                                'id' => 140999,
                                                                'name' => 'BP',
                                                                'segment_id'=> 1086473198
                                                            ),
                                                '141001'=>array(
                                                                'id' => 141001,
                                                                'name' => 'BW',
                                                                'segment_id'=> 1086467821
                                                            ),
                                                '141007'=>array(
                                                                'id' => 141007,
                                                                'name' => 'CD',
                                                                'segment_id'=> 1086467825
                                                            ),
                                                '39592'=> array(
                                                                'id' => 39592,
                                                                'name' => 'CZ',
                                                                'segment_id'=> 1086467856
                                                            ),
                                                '45701'=> array(
                                                                'id' => 45701,
                                                                'name' => 'FAD',
                                                                'segment_id'=> 1086467864 
                                                            ),
                                                '141003'=>array(
                                                                'id' => 141003,
                                                                'name' => 'FM',
                                                                'segment_id'=> 1086473184 
                                                            ),
                                                '44433'=>array(
                                                                'id' => 44433,
                                                                'name' => 'FNM',
                                                                'segment_id'=> 1086469151
                                                            ),
                                                '34015'=> array(
                                                                'id' => 34015,
                                                                'name' => 'FPP',
                                                                'segment_id'=> 1086469258
                                                            ),
                                                '75376'=> array(
                                                                'id' => 75376,
                                                                'name' => 'FTRN',
                                                                'segment_id'=> 1086469395
                                                            ),
                                                '43959'=> array(
                                                                'id' => 43959,
                                                                'name' => 'HSE',
                                                                'segment_id'=> 1086469435  
                                                            ),
                                                '141008'=>array(
                                                                'id' => 141008,
                                                                'name' => 'LL',
                                                                'segment_id'=> 1086469668 
                                                            ),
                                                '41814'=> array(
                                                                'id' => 41814,
                                                                'name' => 'LOP',
                                                                'segment_id'=> 1086470094
                                                            ),
                                                '39594'=> array(
                                                                'id' => 39594,
                                                                'name' => 'LP',
                                                                'segment_id'=> 1086470100 
                                                            ),
                                                '88203'=> array(
                                                                'id' => 88203,
                                                                'name' => 'MDP',
                                                                'segment_id'=> 1086470175
                                                            ),
                                                '141000'=>array(
                                                                'id' => 141000,
                                                                'name' => 'NI',
                                                                'segment_id'=> 1086470177 
                                                            ),
                                                '141005'=>array(
                                                                'id' => 141005,
                                                                'name' => 'PE',
                                                                'segment_id'=> 1086473194
                                                            ),
                                                '140638'=>array(
                                                                'id' => 140638,
                                                                'name' => 'PH',
                                                                'segment_id'=> 1086473197
                                                            ),
                                                '82021'=> array(
                                                                'id' => 82021,
                                                                'name' => 'PT',
                                                                'segment_id'=> 1086470223
                                                            ),
                                                '35793'=> array(
                                                                'id' => 35793,
                                                                'name' => 'PVN',
                                                                'segment_id'=> 1086470249 
                                                            ),
                                                '128975'=>array(
                                                                'id' => 128975,
                                                                'name' => 'RAF',
                                                                'segment_id'=> 1086472737
                                                            ),
                                                '141009'=>array(
                                                                'id' => 141009,
                                                                'name' => 'RWR',
                                                                'segment_id'=> 1086472800
                                                            ),
                                                '138107'=>array(
                                                                'id' => 138107,
                                                                'name' => 'SON',
                                                                'segment_id'=> 1086473136 
                                                            ),
                                                '88204'=> array(
                                                                'id' => 88204,
                                                                'name' => 'SWP',
                                                                'segment_id'=> 1086472856 
                                                            ),
                                                '141002'=>array(
                                                                'id' => 141002,
                                                                'name' => 'TPT',
                                                                'segment_id'=> 1086472952
                                                            ),
                                                '75375'=> array(
                                                                'id' => 75375,
                                                                'name' => 'UAN',
                                                                'segment_id'=> 1086473112 
                                                            ),
                                                '82022'=> array(
                                                                'id' => 82022,
                                                                'name' => 'UNW',
                                                                'segment_id'=> 1086472970 
                                                            ),
                                                '55240'=>array(
                                                                'id' => 55240,
                                                                'name' => 'USPN',
                                                                'segment_id'=> 1086473030
                                                            ),
                                                '33921'=>array(
                                                                'id' => 33921,
                                                                'name' => 'WA',
                                                                'segment_id'=> 1086473037
                                                            ),
                                                '141006'=>array(
                                                                'id' => 141006,
                                                                'name' => 'WOW',
                                                                'segment_id'=> 1086473062 
                                                            ),
                                                '140639'=>array(
                                                                'id' => 140639,
                                                                'name' => 'WTP',
                                                                'segment_id'=> 1086473078 
                                                            ),
                                                '148099'=>array(
                                                                'id' => 148099,
                                                                'name' => 'CR',
                                                                'segment_id'=> 1086467843 
                                                            ),
                                                '148096'=>array(
                                                                'id' => 148096,
                                                                'name' => 'NPN',
                                                                'segment_id'=> 1086470180
                                                            ),
                                                '148097'=>array(
                                                                'id' => 148097,
                                                                'name' => 'TLW',
                                                                'segment_id'=> 1086472887
                                                            ),
                                                '148098'=>array(
                                                                'id' => 148098,
                                                                'name' => 'RRB',
                                                                'segment_id'=> 1086473175
                                                            )
                                            ),
                                        );
$aConfig['common']['dev2'] = array(
    'siteUrl' => 'http://reengage.lopsolutions.local',
    'rootDir' => 'C:/xampp/htdocs/reengage/mark_lop_cross_pollination',
    'language'=>'en',
    'homeModule'=>'campaigns',
    'homeAction'=>'index',
    'loginModule'=>'users',
    'loginAction'=>'login',
    'dbHost'=>'localhost',
    'dbUser'=>'root',
    'dbPassword'=>'',
    'dbName'=>'reengage',
    'nPagerLength'=>'',
    'nPerPageRecords'=>'',
    'sSessionName'=>'userSession',
    'routerClassName' => 'routers',
    'dtDateTime' => "Y-m-d H:i:s",
    'checkSlug'=>false,
    'ongageLists'=> array(
                        '143438'=>array(
                                        'id' => 143438,
                                        'name' => 'Test List',
                                        'segment_id' => 1086553238 
                                    ),
                        '141004'=>array(
                                        'id' => 141004,
                                        'name' => 'AE',
                                        'segment_id' => 1086467538
                                    ),
                        '45700'=> array(
                                        'id' => 45700,
                                        'name' => 'AGN',
                                        'segment_id'=> 1086473205
                                    ),
                        '33877'=> array(
                                        'id' => 33877,
                                        'name' => 'ALR',
                                        'segment_id'=> 1086467669
                                    ),
                        '118305'=>array(
                                        'id' => 118305,
                                        'name' => 'ARTV',
                                        'segment_id'=> 1086467711
                                    ),
                        '140999'=>array(
                                        'id' => 140999,
                                        'name' => 'BP',
                                        'segment_id'=> 1086473198
                                    ),
                        '141001'=>array(
                                        'id' => 141001,
                                        'name' => 'BW',
                                        'segment_id'=> 1086467821
                                    ),
                        '141007'=>array(
                                        'id' => 141007,
                                        'name' => 'CD',
                                        'segment_id'=> 1086467825
                                    ),
                        '39592'=> array(
                                        'id' => 39592,
                                        'name' => 'CZ',
                                        'segment_id'=> 1086467856
                                    ),
                        '45701'=> array(
                                        'id' => 45701,
                                        'name' => 'FAD',
                                        'segment_id'=> 1086467864 
                                    ),
                        '141003'=>array(
                                        'id' => 141003,
                                        'name' => 'FM',
                                        'segment_id'=> 1086473184 
                                    ),
                        '44433'=>array(
                                        'id' => 44433,
                                        'name' => 'FNM',
                                        'segment_id'=> 1086469151
                                    ),
                        '34015'=> array(
                                        'id' => 34015,
                                        'name' => 'FPP',
                                        'segment_id'=> 1086469258
                                    ),
                        '75376'=> array(
                                        'id' => 75376,
                                        'name' => 'FTRN',
                                        'segment_id'=> 1086469395
                                    ),
                        '43959'=> array(
                                        'id' => 43959,
                                        'name' => 'HSE',
                                        'segment_id'=> 1086469435  
                                    ),
                        '141008'=>array(
                                        'id' => 141008,
                                        'name' => 'LL',
                                        'segment_id'=> 1086469668 
                                    ),
                        '41814'=> array(
                                        'id' => 41814,
                                        'name' => 'LOP',
                                        'segment_id'=> 1086470094
                                    ),
                        '39594'=> array(
                                        'id' => 39594,
                                        'name' => 'LP',
                                        'segment_id'=> 1086470100 
                                    ),
                        '88203'=> array(
                                        'id' => 88203,
                                        'name' => 'MDP',
                                        'segment_id'=> 1086470175
                                    ),
                        '141000'=>array(
                                        'id' => 141000,
                                        'name' => 'NI',
                                        'segment_id'=> 1086470177 
                                    ),
                        '141005'=>array(
                                        'id' => 141005,
                                        'name' => 'PE',
                                        'segment_id'=> 1086473194
                                    ),
                        '140638'=>array(
                                        'id' => 140638,
                                        'name' => 'PH',
                                        'segment_id'=> 1086473197
                                    ),
                        '82021'=> array(
                                        'id' => 82021,
                                        'name' => 'PT',
                                        'segment_id'=> 1086470223
                                    ),
                        '35793'=> array(
                                        'id' => 35793,
                                        'name' => 'PVN',
                                        'segment_id'=> 1086470249 
                                    ),
                        '128975'=>array(
                                        'id' => 128975,
                                        'name' => 'RAF',
                                        'segment_id'=> 1086472737
                                    ),
                        '141009'=>array(
                                        'id' => 141009,
                                        'name' => 'RWR',
                                        'segment_id'=> 1086472800
                                    ),
                        '138107'=>array(
                                        'id' => 138107,
                                        'name' => 'SON',
                                        'segment_id'=> 1086473136 
                                    ),
                        '88204'=> array(
                                        'id' => 88204,
                                        'name' => 'SWP',
                                        'segment_id'=> 1086472856 
                                    ),
                        '141002'=>array(
                                        'id' => 141002,
                                        'name' => 'TPT',
                                        'segment_id'=> 1086472952
                                    ),
                        '75375'=> array(
                                        'id' => 75375,
                                        'name' => 'UAN',
                                        'segment_id'=> 1086473112 
                                    ),
                        '82022'=> array(
                                        'id' => 82022,
                                        'name' => 'UNW',
                                        'segment_id'=> 1086472970 
                                    ),
                        '55240'=>array(
                                        'id' => 55240,
                                        'name' => 'USPN',
                                        'segment_id'=> 1086473030
                                    ),
                        '33921'=>array(
                                        'id' => 33921,
                                        'name' => 'WA',
                                        'segment_id'=> 1086473037
                                    ),
                        '141006'=>array(
                                        'id' => 141006,
                                        'name' => 'WOW',
                                        'segment_id'=> 1086473062 
                                    ),
                        '140639'=>array(
                                        'id' => 140639,
                                        'name' => 'WTP',
                                        'segment_id'=> 1086473078 
                                    ),
                        '148099'=>array(
                                        'id' => 148099,
                                        'name' => 'CR',
                                        'segment_id'=> 1086467843 
                                    ),
                        '148096'=>array(
                                        'id' => 148096,
                                        'name' => 'NPN',
                                        'segment_id'=> 1086470180
                                    ),
                        '148097'=>array(
                                        'id' => 148097,
                                        'name' => 'TLW',
                                        'segment_id'=> 1086472887
                                    ),
                        '148098'=>array(
                                        'id' => 148098,
                                        'name' => 'RRB',
                                        'segment_id'=> 1086473175
                                    )
                    ),
                 );
                
$aConfig['common']['stage'] = array(
                            'siteUrl' => 'http://stage.reengage.lopsolutions.com',
                            'rootDir' => '/home/reengagelop/public_html/stage_mark_lop_cross_pollination',
                            'language'=>'en',
                            'homeModule'=>'campaigns',
                            'homeAction'=>'index',
                            'loginModule'=>'',
                            'loginAction'=>'',
                            'dbHost'=>'localhost',
                            'dbUser'=>'reengagelop_reengage',
                            'dbPassword'=>'mnucq_[_^RrT',
                            'dbName'=>'reengagelop_staging',
                            'nPagerLength'=>'',
                            'nPerPageRecords'=>'',
                            'sSessionName'=>'userSession',
                            'routerClassName' => 'routers',
                            'dtDateTime' => "Y-m-d H:i:s",
                            'checkSlug'=>false,
                            'ongageLists'=> array(
                                            '143438'=>array(
                                                            'id' => 143438,
                                                            'name' => 'Test List',
                                                            'segment_id' => 1086553238 
                                                        ),
                                            '141004'=>array(
                                                            'id' => 141004,
                                                            'name' => 'AE',
                                                            'segment_id' => 1086467538
                                                        ),
                                            '45700'=> array(
                                                            'id' => 45700,
                                                            'name' => 'AGN',
                                                            'segment_id'=> 1086473205
                                                        ),
                                            '33877'=> array(
                                                            'id' => 33877,
                                                            'name' => 'ALR',
                                                            'segment_id'=> 1086467669
                                                        ),
                                            '118305'=>array(
                                                            'id' => 118305,
                                                            'name' => 'ARTV',
                                                            'segment_id'=> 1086467711
                                                        ),
                                            '140999'=>array(
                                                            'id' => 140999,
                                                            'name' => 'BP',
                                                            'segment_id'=> 1086473198
                                                        ),
                                            '141001'=>array(
                                                            'id' => 141001,
                                                            'name' => 'BW',
                                                            'segment_id'=> 1086467821
                                                        ),
                                            '141007'=>array(
                                                            'id' => 141007,
                                                            'name' => 'CD',
                                                            'segment_id'=> 1086467825
                                                        ),
                                            '39592'=> array(
                                                            'id' => 39592,
                                                            'name' => 'CZ',
                                                            'segment_id'=> 1086467856
                                                        ),
                                            '45701'=> array(
                                                            'id' => 45701,
                                                            'name' => 'FAD',
                                                            'segment_id'=> 1086467864 
                                                        ),
                                            '141003'=>array(
                                                            'id' => 141003,
                                                            'name' => 'FM',
                                                            'segment_id'=> 1086473184 
                                                        ),
                                            '44433'=>array(
                                                            'id' => 44433,
                                                            'name' => 'FNM',
                                                            'segment_id'=> 1086469151
                                                        ),
                                            '34015'=> array(
                                                            'id' => 34015,
                                                            'name' => 'FPP',
                                                            'segment_id'=> 1086469258
                                                        ),
                                            '75376'=> array(
                                                            'id' => 75376,
                                                            'name' => 'FTRN',
                                                            'segment_id'=> 1086469395
                                                        ),
                                            '43959'=> array(
                                                            'id' => 43959,
                                                            'name' => 'HSE',
                                                            'segment_id'=> 1086469435  
                                                        ),
                                            '141008'=>array(
                                                            'id' => 141008,
                                                            'name' => 'LL',
                                                            'segment_id'=> 1086469668 
                                                        ),
                                            '41814'=> array(
                                                            'id' => 41814,
                                                            'name' => 'LOP',
                                                            'segment_id'=> 1086470094
                                                        ),
                                            '39594'=> array(
                                                            'id' => 39594,
                                                            'name' => 'LP',
                                                            'segment_id'=> 1086470100 
                                                        ),
                                            '88203'=> array(
                                                            'id' => 88203,
                                                            'name' => 'MDP',
                                                            'segment_id'=> 1086470175
                                                        ),
                                            '141000'=>array(
                                                            'id' => 141000,
                                                            'name' => 'NI',
                                                            'segment_id'=> 1086470177 
                                                        ),
                                            '141005'=>array(
                                                            'id' => 141005,
                                                            'name' => 'PE',
                                                            'segment_id'=> 1086473194
                                                        ),
                                            '140638'=>array(
                                                            'id' => 140638,
                                                            'name' => 'PH',
                                                            'segment_id'=> 1086473197
                                                        ),
                                            '82021'=> array(
                                                            'id' => 82021,
                                                            'name' => 'PT',
                                                            'segment_id'=> 1086470223
                                                        ),
                                            '35793'=> array(
                                                            'id' => 35793,
                                                            'name' => 'PVN',
                                                            'segment_id'=> 1086470249 
                                                        ),
                                            '128975'=>array(
                                                            'id' => 128975,
                                                            'name' => 'RAF',
                                                            'segment_id'=> 1086472737
                                                        ),
                                            '141009'=>array(
                                                            'id' => 141009,
                                                            'name' => 'RWR',
                                                            'segment_id'=> 1086472800
                                                        ),
                                            '138107'=>array(
                                                            'id' => 138107,
                                                            'name' => 'SON',
                                                            'segment_id'=> 1086473136 
                                                        ),
                                            '88204'=> array(
                                                            'id' => 88204,
                                                            'name' => 'SWP',
                                                            'segment_id'=> 1086472856 
                                                        ),
                                            '141002'=>array(
                                                            'id' => 141002,
                                                            'name' => 'TPT',
                                                            'segment_id'=> 1086472952
                                                        ),
                                            '75375'=> array(
                                                            'id' => 75375,
                                                            'name' => 'UAN',
                                                            'segment_id'=> 1086473112 
                                                        ),
                                            '82022'=> array(
                                                            'id' => 82022,
                                                            'name' => 'UNW',
                                                            'segment_id'=> 1086472970 
                                                        ),
                                            '55240'=>array(
                                                            'id' => 55240,
                                                            'name' => 'USPN',
                                                            'segment_id'=> 1086473030
                                                        ),
                                            '33921'=>array(
                                                            'id' => 33921,
                                                            'name' => 'WA',
                                                            'segment_id'=> 1086473037
                                                        ),
                                            '141006'=>array(
                                                            'id' => 141006,
                                                            'name' => 'WOW',
                                                            'segment_id'=> 1086473062 
                                                        ),
                                            '140639'=>array(
                                                            'id' => 140639,
                                                            'name' => 'WTP',
                                                            'segment_id'=> 1086473078 
                                                        ),
                                            '148099'=>array(
                                                            'id' => 148099,
                                                            'name' => 'CR',
                                                            'segment_id'=> 1086467843 
                                                        ),
                                            '148096'=>array(
                                                            'id' => 148096,
                                                            'name' => 'NPN',
                                                            'segment_id'=> 1086470180
                                                        ),
                                            '148097'=>array(
                                                            'id' => 148097,
                                                            'name' => 'TLW',
                                                            'segment_id'=> 1086472887
                                                        ),
                                            '148098'=>array(
                                                            'id' => 148098,
                                                            'name' => 'RRB',
                                                            'segment_id'=> 1086473175
                                                        )
                                        ),
                                    );
$aConfig['common']['prod'] = array(
                            'siteUrl' => 'http://reengage.lopsolutions.com',
                            'rootDir' => '/home/reengagelop/public_html/mark_lop_cross_pollination',
                            'language'=>'en',
                            'homeModule'=>'campaigns',
                            'homeAction'=>'index',
                            'loginModule'=>'users',
                            'loginAction'=>'login',
                            'dbHost'=>'localhost',
                            'dbUser'=>'reengagelop_reengage',
                            'dbPassword'=>'mnucq_[_^RrT',
                            'dbName'=>'reengagelop_reengage',
                            'nPagerLength'=>'',
                            'nPerPageRecords'=>'',
                            'sSessionName'=>'userSession',
                            'routerClassName' => 'routers',
                            'dtDateTime' => "Y-m-d H:i:s",
                            'checkSlug'=>false,
                            'ongageLists'=> array(
                                                '143438'=>array(
                                                                'id' => 143438,
                                                                'name' => 'Test List',
                                                                'segment_id' => 1086553238 
                                                            ),
                                                '141004'=>array(
                                                                'id' => 141004,
                                                                'name' => 'AE',
                                                                'segment_id' => 1086467538
                                                            ),
                                                '45700'=> array(
                                                                'id' => 45700,
                                                                'name' => 'AGN',
                                                                'segment_id'=> 1086473205
                                                            ),
                                                '33877'=> array(
                                                                'id' => 33877,
                                                                'name' => 'ALR',
                                                                'segment_id'=> 1086467669
                                                            ),
                                                '118305'=>array(
                                                                'id' => 118305,
                                                                'name' => 'ARTV',
                                                                'segment_id'=> 1086467711
                                                            ),
                                                '140999'=>array(
                                                                'id' => 140999,
                                                                'name' => 'BP',
                                                                'segment_id'=> 1086473198
                                                            ),
                                                '141001'=>array(
                                                                'id' => 141001,
                                                                'name' => 'BW',
                                                                'segment_id'=> 1086467821
                                                            ),
                                                '141007'=>array(
                                                                'id' => 141007,
                                                                'name' => 'CD',
                                                                'segment_id'=> 1086467825
                                                            ),
                                                '39592'=> array(
                                                                'id' => 39592,
                                                                'name' => 'CZ',
                                                                'segment_id'=> 1086467856
                                                            ),
                                                '45701'=> array(
                                                                'id' => 45701,
                                                                'name' => 'FAD',
                                                                'segment_id'=> 1086467864 
                                                            ),
                                                '141003'=>array(
                                                                'id' => 141003,
                                                                'name' => 'FM',
                                                                'segment_id'=> 1086473184 
                                                            ),
                                                '44433'=>array(
                                                                'id' => 44433,
                                                                'name' => 'FNM',
                                                                'segment_id'=> 1086469151
                                                            ),
                                                '34015'=> array(
                                                                'id' => 34015,
                                                                'name' => 'FPP',
                                                                'segment_id'=> 1086469258
                                                            ),
                                                '75376'=> array(
                                                                'id' => 75376,
                                                                'name' => 'FTRN',
                                                                'segment_id'=> 1086469395
                                                            ),
                                                '43959'=> array(
                                                                'id' => 43959,
                                                                'name' => 'HSE',
                                                                'segment_id'=> 1086469435  
                                                            ),
                                                '141008'=>array(
                                                                'id' => 141008,
                                                                'name' => 'LL',
                                                                'segment_id'=> 1086469668 
                                                            ),
                                                '41814'=> array(
                                                                'id' => 41814,
                                                                'name' => 'LOP',
                                                                'segment_id'=> 1086470094
                                                            ),
                                                '39594'=> array(
                                                                'id' => 39594,
                                                                'name' => 'LP',
                                                                'segment_id'=> 1086470100 
                                                            ),
                                                '88203'=> array(
                                                                'id' => 88203,
                                                                'name' => 'MDP',
                                                                'segment_id'=> 1086470175
                                                            ),
                                                '141000'=>array(
                                                                'id' => 141000,
                                                                'name' => 'NI',
                                                                'segment_id'=> 1086470177 
                                                            ),
                                                '141005'=>array(
                                                                'id' => 141005,
                                                                'name' => 'PE',
                                                                'segment_id'=> 1086473194
                                                            ),
                                                '140638'=>array(
                                                                'id' => 140638,
                                                                'name' => 'PH',
                                                                'segment_id'=> 1086473197
                                                            ),
                                                '82021'=> array(
                                                                'id' => 82021,
                                                                'name' => 'PT',
                                                                'segment_id'=> 1086470223
                                                            ),
                                                '35793'=> array(
                                                                'id' => 35793,
                                                                'name' => 'PVN',
                                                                'segment_id'=> 1086470249 
                                                            ),
                                                '128975'=>array(
                                                                'id' => 128975,
                                                                'name' => 'RAF',
                                                                'segment_id'=> 1086472737
                                                            ),
                                                '141009'=>array(
                                                                'id' => 141009,
                                                                'name' => 'RWR',
                                                                'segment_id'=> 1086472800
                                                            ),
                                                '138107'=>array(
                                                                'id' => 138107,
                                                                'name' => 'SON',
                                                                'segment_id'=> 1086473136 
                                                            ),
                                                '88204'=> array(
                                                                'id' => 88204,
                                                                'name' => 'SWP',
                                                                'segment_id'=> 1086472856 
                                                            ),
                                                '141002'=>array(
                                                                'id' => 141002,
                                                                'name' => 'TPT',
                                                                'segment_id'=> 1086472952
                                                            ),
                                                '75375'=> array(
                                                                'id' => 75375,
                                                                'name' => 'UAN',
                                                                'segment_id'=> 1086473112 
                                                            ),
                                                '82022'=> array(
                                                                'id' => 82022,
                                                                'name' => 'UNW',
                                                                'segment_id'=> 1086472970 
                                                            ),
                                                '55240'=>array(
                                                                'id' => 55240,
                                                                'name' => 'USPN',
                                                                'segment_id'=> 1086473030
                                                            ),
                                                '33921'=>array(
                                                                'id' => 33921,
                                                                'name' => 'WA',
                                                                'segment_id'=> 1086473037
                                                            ),
                                                '141006'=>array(
                                                                'id' => 141006,
                                                                'name' => 'WOW',
                                                                'segment_id'=> 1086473062 
                                                            ),
                                                '140639'=>array(
                                                                'id' => 140639,
                                                                'name' => 'WTP',
                                                                'segment_id'=> 1086473078 
                                                            ),
                                                '148099'=>array(
                                                                'id' => 148099,
                                                                'name' => 'CR',
                                                                'segment_id'=> 1086467843 
                                                            ),
                                                '148096'=>array(
                                                                'id' => 148096,
                                                                'name' => 'NPN',
                                                                'segment_id'=> 1086470180
                                                            ),
                                                '148097'=>array(
                                                                'id' => 148097,
                                                                'name' => 'TLW',
                                                                'segment_id'=> 1086472887
                                                            ),
                                                '148098'=>array(
                                                                'id' => 148098,
                                                                'name' => 'RRB',
                                                                'segment_id'=> 1086473175
                                                            )
                                            ),
                                    );
// $aConfig['common']['maropost'] = array(
//                                 'siteUrl' => '',
//                                 'rootDir' => 'D:/Stepin_Solution/mark_lop_cross_pollination',
//                                 'language'=>'en',
//                                 'homeModule'=>'campaigns',
//                                 'homeAction'=>'index',
//                                 'loginModule'=>'users',
//                                 'loginAction'=>'login',
//                                 'dbHost'=>'localhost',
//                                 'dbUser'=>'root',
//                                 'dbPassword'=>'',
//                                 'dbName'=>'sunset_policy',
//                                 'nPagerLength'=>'',
//                                 'nPerPageRecords'=>'',
//                                 'sSessionName'=>'userSession',
//                                 'routerClassName' => 'routers',
//                                 'dtDateTime' => "Y-m-d H:i:s",
//                                 'checkSlug'=>false,
//                                 );