<style>
/* Custom CSS for smaller button */
.smaller-btn {
    font-size: 12px !important; /* Adjust the font size as needed */
    padding: 3px 6px !important; /* Adjust padding as needed */
}

.select2-container--default .select2-selection--multiple{
    height: 45px !important;
}
.select2-container{
    width: 100% !important;
}
.footable .pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px !important; 
}

.footable .pagination li {
    display: inline-block;
    margin: 0 5px;
}

.footable .pagination a, .footable .pagination span {
    font-size: 12px; /* Increase font size */
    padding: 10px 15px; /* Increase padding to make buttons bigger */
    border-radius: 5px;
    border: 1px solid #ddd;
}

.footable .pagination .active a {
    background-color: #007bff; /* Active page background */
    color: #fff; /* Active page text color */
}

.footable .pagination a:hover {
    background-color: #f0f0f0; /* Hover effect */
}
</style>

<div id="wrapper">
    <div class="gray-bg">
        <div class="wrapper wrapper-content animated fadeInRight">
            <div class="row">
                <div class="col-lg-12">
                    <div class="ibox ">
                        <div class="ibox-title d-flex justify-content-between">
                            <h5>
                                Sunsetted Reports
                                <?php
                                if (empty($aLstThreedayLeeds)) {
                                    $msg = "No Lists found";
                                    echo "</br></br>";
                                    echo $msg;
                                }
                                ?>
                                <?php
                                if ($oSession->getSession('sDisplayMessage')) {
                                ?>
                                    <div class="row-fluid">
                                        <div class="span12">
                                            <div class="alert alert-success">
                                                <strong>
                                                    <?php echo $oSession->getSession('sDisplayMessage', 1); ?>
                                                </strong>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>
                            </h5>
                        </div>
                        <div class="ibox-content p-2" > 
                            <form action="<?php echo getconfig('siteUrl') . "/Dashboard/sunsettedreport"; ?>" method="post">
                                <div class="row m-1">
                                    <div class="col-md-2">
                                        <label for="list_name" class="form-label">Select list:</label><br>
                                        <select class="js-example-basic-multiple form-control" name="states_Sunsetted[]" id="listdropdown"  multiple="multiple">
                                            <option value="all">All List</option>
                                            <?php
                                            $oListId = array('*');
                                            $sCondition = 'deleted = 0';
                                            $selectedList = isset($_POST['states_Sunsetted']) ? $_POST['states_Sunsetted'] : array(); // Get selected values as an array
                                            $oLists = new lists($this->dbConfig);
                                            $aOngageListID = $oLists->getLists($oListId, $sCondition);

                                            foreach ($aOngageListID as $OngageListID) {
                                                $isSelected = in_array($OngageListID['list_id'], $selectedList) ? 'selected' : ''; // Check if value is in the array
                                            ?>
                                                <option value="<?php echo $OngageListID['list_id']; ?>" <?php echo $isSelected; ?>>
                                                    <?php echo $OngageListID['list_name']; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                   
                                    <div class="col-md-2">
                                        <label for="cmpDatefrom" class="form-label">Compare Date From:</label>
                                        <input type="date" class="form-control" id="cmpDatefrom" name="cmpDatefrom"  value="<?php echo !empty($_POST['cmpDatefrom']) ? $_POST['cmpDatefrom'] : $ncmpDatefrom; ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="cmpDateto" class="form-label">Compare Date To:</label>
                                        <input type="date" class="form-control" id="cmpDateto" name="cmpDateto" value="<?php echo !empty($_POST['cmpDateto']) ? $_POST['cmpDateto'] : $ncmpDateto; ?>">
                                    </div>
                                    <div class="col-md-6 d-flex align-items-center">
                                        <div class="col-md-2" style="margin-top: 14px;">
                                            <button type="submit" class="btn btn-primary mt-2"><?php echo __('Submit'); ?></button>
                                        </div>
                                        <div class="col-md-6" style="margin-top: 14px; margin-left: 10px;">
                                            <button type="button" class="btn btn-secondary mt-2" id="resetBtn"><?php echo __('Reset'); ?></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="ibox-content mt-4">
                            <table class="footable table table-stripped" data-page-size="1000" data-filter=#filter>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>List id</th>
                                        <th>Total</th>
                                        <th>Active</th>
                                        <th>Bounced</th>
                                        <th>Complaint</th>
                                        <th>Unsubscribed</th>
                                        <?php echo isset($_POST['cmpDateto']) ? '' : '<th>Created date</th>' ?>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $aListIdToNameMap = [];
                                    foreach ($aOngageListID as $OngageListID) {
                                        $aListIdToNameMap[$OngageListID['list_id']] = $OngageListID['list_name'];
                                    }
                                    foreach($aLstThreedayLeeds as $key => $aListData){
                                        $listid = $aListData['listid'];
                                        $listName = isset($aListIdToNameMap[$listid]) ? $aListIdToNameMap[$listid] : 'Unknown';
                                    ?>
                                        <tr>
                                            <td><?php echo $key + 1 ?></td>
                                            <td><?php echo $listName . ' (' . $listid . ')' ?></td>
                                            <td><?php echo $aListData['total'] ?></td>
                                            <td><?php echo $aListData['active'] ?></td>
                                            <td><?php echo $aListData['bounced'] ?></td>
                                            <td><?php echo $aListData['complaint'] ?></td>
                                            <td><?php echo $aListData['unsubscribed'] ?></td>
                                            <td><?php echo isset($_POST['cmpDateto']) ? '' : $aListData['created']; ?></td>
                                            
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                    <tfoot>
                                        <tr>
                                            <td colspan="8">
                                                <div class="pagination"></div>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script>
     $(document).ready(function(){
        $('#resetBtn').on('click', function() {
            $('#cmpDatefrom').val('');
            $('#cmpDateto').val('');
            $('#listdropdown').val(null).trigger('change');
        });
    });
</script>
