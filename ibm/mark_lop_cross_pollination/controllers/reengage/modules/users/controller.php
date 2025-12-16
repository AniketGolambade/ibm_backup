<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
  class usersController
  {
        public $aLayout = array('login'=>'login','logout'=>'main');
        public $aLoginRequired = array('login'=>false,'logout'=>true);
        
        public function __construct() 
        {
            global $sAction;
            global $oUser;

			if ($this->aLoginRequired[$sAction]) 
                {                
                        if (!$oUser->isLoggedin()) {
                                redirect(getConfig('siteUrl') . '/users/login');
                        }
                }

            if ($this->aLoginRequired[$sAction])
		{
			if (!$oUser->isLoggedin())
			{
				redirect(getConfig('siteUrl').'/'.getConfig('loginModule').'/'.getConfig('loginAction'));
			}
		}

        }
        public function calllogin()
        {
                global $oSession;
		$oUser = new users();
		$sMessage =__('User_logged_in_successfully');
		$sUserName = isset($_POST["username"])?$_POST["username"]:"";
		$sPassword = isset($_POST["password"])?$_POST["password"]:"";
		if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) 
		{
                        
			$sTableName = 'users';
			$aFields = array
						(
							array
								(
									'field'=>'email',
									'value'=>$sUserName,
									'validation'=>'required',
									'message'=>__('email_required')
								),
							array
								(
									'field'=>'Password',
									'value'=>$sPassword,
									'validation'=>'required',
									'message'=>__('password_required')
								),
							array
								(
									'field'=>'wrong_credentials',
									'aCredentials'=>array('email','password'),
									'aDataForSession'=> array('id_user','email'),
									'tableName'=>$sTableName,
									'value'=>array($sUserName,$sPassword),
									'validation'=>'isLoggedin',
									'message'=>__('username_or_password_is_not_valid')
								),

						);
			$bIsValid = $oUser->validateData($aFields);
			if($bIsValid)
			{
				$oUser->doLogin($bIsValid);
				$oUser->isLoggedin();
				$oSession->setSession('sDisplayMessage',$sMessage);
				redirect(getConfig('siteUrl').'/users/login');
			}
                }
                if ($oUser->isLoggedin())
		{
			redirect(getconfig('siteUrl').'/');
		}
		else
		{
			require('login.tpl.php');
		}
        }
        public function callLogout()
	{

		global $oUser;
		global $oSession;

		$oUser->doLogOut();
		unset($oUser);
		unset($oSession);
		redirect(getConfig('siteUrl') . '/' . getConfig('loginModule') . '/' . getConfig('loginAction'));
	}
        
  }