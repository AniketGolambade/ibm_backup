<div class="middle-box text-center loginscreen animated fadeInDown">
	<div>
		<div>
			<h1 class="logo-name" style="margin-left:2px; color:#D3D3D3; font-size:90px; font-thickness:90px; letter-spacing: normal;"><?php echo __('openfi'); ?></h1>
		</div>
		<br>
		<form class="m-t" role="form" method="POST" action="<?php echo getConfig('siteUrl') . '/users/login' ?>">
			<span class="error-msg fadeInDown " STYLE="COLOR:RED;">
				<?php
				if ($oSession->hasError('success_message')) {
					echo "<label class='success-msg'>" . $oSession->getError('success_message') . "</label><br>";
				}
				if ($oSession->hasError('wrong_credentials')) {
					echo "<label class='error-msg '>" . $oSession->getError('wrong_credentials') . "</label><br>";
				}
				?>
			</span>
			<div class="form-group">
				<input type="text" class="form-control" placeholder="Username" name="username">
			</div></br>
			<div class="form-group">
				<input type="password" class="form-control" placeholder="Password" name="password">
			</div></br>
			<div class="form-group text-center">
				<div class="mx-auto">
					<input type="submit" name="submit" id="loginBtn" class="btn btn-primary" style="padding: 10px 145px; font-size: 16px;" value="<?php echo __('login'); ?>">
				</div>
			</div>




		</form>
	</div>
</div>