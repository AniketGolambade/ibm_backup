<style>
    .select2-container--default .select2-selection--multiple{
        height: 45px !important;
    }
    .select2-container{
        width: 100% !important;
    }
</style>   
<div id="wrapper">
    <div class="gray-bg">
        <div class="wrapper wrapper-content animated fadeInRight">
            <div class="row">
                <div class="col-lg-12">
                    <div class="ibox ">
                        <div class="ibox-title">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5> Leads Dashboard </h5>
                                </div>
                                <div class="col-md-4 col-auto text-center">
                                    <?php
                                    if ($oSession->getSession('sDisplayMessage')) {
                                    ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong><?php echo $oSession->getSession('sDisplayMessage', 1); ?></strong> 
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>  
                    <div class="ibox "> 
                        <div class="ibox-content p-2" >  
                            <div class="row">
                                <?php
                                    if (empty($aLeadsCount)) { ?> 
                                        <div class="col-12"><h5>Recent Leades count not matched</h5></div>
                                        <?php 
                                    }
                                
                                    foreach($aLstThreedayLeeds as $LeedData)
                                    {
                                        $originalDate = $LeedData['dates'];
                                        $dateTime = new DateTime($originalDate);
                                        $formattedDate = $dateTime->format('j M Y l');
                                ?>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo $formattedDate; ?></h5>
                                            <p class="card-text"><b><?php echo $LeedData['count']; ?></b></p>
                                            <p class="card-text"><small class="text-muted">Total leads count</small></p>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="ibox "> 
                        <div class="ibox-content p-2" > 
                            <form action="<?php echo getconfig('siteUrl') . "/Dashboard/index"; ?>" method="post">
                                <div class="row m-1">
                                    <div class="col-md-2">
                                        <label for="fromDate" class="form-label">From Date:</label>
                                        <input type="date" class="form-control" id="fromDate" name="fromDate" required value="<?php echo isset($_POST['fromDate']) ? $_POST['fromDate'] : $nFromDate; ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="toDate" class="form-label">To Date:</label>
                                        <input type="date" class="form-control" id="toDate" name="toDate" required value="<?php echo isset($_POST['toDate']) ? $_POST['toDate'] : $nToDate; ?>">
                                    </div>

                                    <div class="col-md-2">
                                        <label for="list_name" class="form-label">Select list:</label><br>
                                        <select class="js-example-basic-multiple form-control" sty name="states[]" multiple="multiple">
                                            <option value="all">All List</option>
                                            <?php
                                            $oListId = array('*');
                                            $sCondition = 'deleted = 0';
                                            $selectedList = isset($_POST['list_name']) ? $_POST['list_name'] : ''; // Get the selected value

                                            $oLists = new lists($this->dbConfig);
                                            $aOngageListID = $oLists->getLists($oListId, $sCondition);

                                            foreach ($aOngageListID as $OngageListID) {
                                                $isSelected = ($selectedList == $OngageListID['list_name']) ? 'selected' : '';
                                            ?>
                                                <option value="<?php echo $OngageListID['list_id']; ?>" <?php echo $isSelected; ?>>
                                                    <?php echo $OngageListID['list_name']; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="col-md-2 d-flex align-items-center">
                                        <div class="form-check">
                                            <label class="form-check-label" style="margin-top: 20px;">
                                                <input type="checkbox" class="form-check-input" name="datewise" value="true" <?php echo isset($_POST['datewise'])? 'checked':'' ?> >Date Wise
                                            </label>
                                        </div>
                                        <div class="col-md-3" style="margin-top: 14px;">
                                            <button type="submit" class="btn btn-primary mt-2"><?php echo __('Submit'); ?></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="ibox "> 
                        <div class="ibox-content p-2" > 
                            <table class="footable table table-stripped" data-page-size="1000" data-filter=#filter>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Ongage list</th>
                                        <th>Leads count</th>
                                        <?php echo isset($_POST['datewise'])? '<th>Created date</th>':'' ?> 
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach($aLeadsCount as $key => $aLeadsCountData){
                                    ?>
                                        <tr>
                                            <td><?php echo $key + 1 ?></td>
                                            <td><?php echo $aLeadsCountData['list_name'] . ' ( ' . $aLeadsCountData['list_id'] . ' )' ?></td>
                                            <td><?php echo isset($aLeadsCountData['record_count']) ? $aLeadsCountData['record_count'] : ""; ?></td>
                                            <td><?php echo isset($aLeadsCountData['created_date']) ? $aLeadsCountData['created_date'] : ""; ?></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>