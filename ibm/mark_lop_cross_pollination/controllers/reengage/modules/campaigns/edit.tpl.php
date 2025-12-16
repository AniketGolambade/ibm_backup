
<div id="wrapper">

<div  class="gray-bg">
<div class="row border-bottom">
</div>
    

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <h5>Form</h5>
                </div>
                <div class="ibox-content">
                    <form method ="POST"  enctype="multipart/form-data">
                        <div class="form-group  row">
                            <label class="col-sm-2 col-form-label">Campaign Name:</label>
                            <div class="col-sm-10">
                                <input type="text" id="campaign_name" name="campaign_name" class="form-control" value="<?php echo $aCampaignsQuery[0]['title'];?>">
                            </div>
                        </div>
                        <div class="form-group row">
                             <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <label class="col-form-label">File Upload :</label>
                                    </div>
                                    <div class="col-sm-9">
                                        <input type="file" class="upld-file upload-btn" id="file" name="the_file">
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                        <div class="form-group row">
                                    <div class="col-sm-6">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <label class="col-form-label">Select list:</label>
                                            </div>
                                            
                                            <div class="col-sm-8">
                                                <select class="form-control m-b" name="list_name" id="list_name">
                                                    <option value="">Ongage List</option>
                                                        <?php $aOngageListID=getconfig('ongageLists');
                                                            foreach($aOngageListID as $OngageListID) { 
                                                                if($OngageListID['id'] == $aCampaignsQuery[0]['ongage_list_id']){
                                                                    $selected = 'selected';
                                                                }
                                                                else{
                                                                    $selected = '';
                                                                }
                                                                ?>
                                                            <option <?php echo $selected; ?> value="<?php echo $OngageListID['id']; ?>"><?php echo $OngageListID['name']; ?></option>
                                                        <?php } ?>
                                                </select>                                        
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6">
                                        <div class="form-group row">
                                            <div class="col-sm-3">
                                                <label class="col-form-label">Quota :</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="text" id="quota" name="quota" class="form-control" value="<?php echo $aCampaignsQuery[0]['quota']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <div class="form-group row">
                                            <div class="col-sm-4">
                                                <label class="col-form-label">Message Id :</label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="text" id="message_id" name="message_id" class="form-control" value="<?php echo isset($aCampaignsQuery[0]['message_id']) && !empty($aCampaignsQuery[0]['message_id']) ? $aCampaignsQuery[0]['message_id'] : '';?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group row">
                                            <div class="col-sm-3">
                                                <label class="col-form-label">Connection Id :</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="text" id="connection_id" name="connection_id" class="form-control" value="<?php echo isset($aCampaignsQuery[0]['connection_id']) && !empty($aCampaignsQuery[0]['connection_id']) ? $aCampaignsQuery[0]['connection_id'] : '';?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group row">
                                            <div class="col-sm-4">
                                                <label class="col-form-label">Vendor Id :</label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="text" id="vid" name="vid" class="form-control"  value= "<?php echo isset($aCampaignsQuery[0]['vid']) && !empty($aCampaignsQuery[0]['vid']) ? $aCampaignsQuery[0]['vid'] : '';?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-sm-offset-2">
                            <input class="btn btn-primary btn-sm" type="submit" value="update" name="update">
                                <a href="<?php echo getConfig('siteUrl') . '/'; ?> " class="btn btn-danger btn-sm" >Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


</div>
</div>

