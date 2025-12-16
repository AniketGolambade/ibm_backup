<div id="wrapper">
    <div class="gray-bg">
        <div class="wrapper wrapper-content animated fadeInRight">
            <div class="row">
                <div class="col-lg-12">
                    <div class="ibox ">
                        <div class="ibox-title d-flex justify-content-between">
                            <h5>
                                Settings
                            </h5>
                        </div>
                        <div class="ibox-content mt-4">

                        <div class="col-md-3">
                            <form method="post">
                                <label class="form-check-label">Daily Cap</label>
                                <input type="input" name="list_daily_cap" value="<?php echo $aGetListDailyCap['list_daily_cap'] ?>" require>
                                <button type="submit" class="btn btn-primary mt-2"><?php echo __('Submit'); ?></button>
                            </form>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
