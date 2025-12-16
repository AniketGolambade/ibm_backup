<div id="wrapper">
    <div class="gray-bg">
        <div class="wrapper wrapper-content animated fadeInRight">
            <div class="row">
                <div class="col-lg-12">
                    <div class="ibox ">
                        <div class="ibox-title d-flex justify-content-between">
                            <h5>
                                Inbox Mailers Dashboard
                                <?php
                                if (empty($aLeadsCount)) {
                                    $msg = "No Record found";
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
                            <div>
                                <?php echo "<a class='btn btn-danger' href='" . getconfig('siteUrl') . "/users/logout'>" . __('Logout') . "</a>"; ?>
                            </div>
                        </div>


                        <form action="<?php echo getconfig('siteUrl') . "/inboxDashboard/index"; ?>" method="post" style="padding-top: 20px;">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="fromDate" class="form-label">From Date:</label>
                                    <input type="date" class="form-control" id="fromDate" name="fromDate" required value="<?php echo isset($_POST['fromDate']) ? $_POST['fromDate'] : $nFromDate; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="toDate" class="form-label">To Date:</label>
                                    <input type="date" class="form-control" id="toDate" name="toDate" required value="<?php echo isset($_POST['toDate']) ? $_POST['toDate'] : $nToDate; ?>">
                                </div>
                                <!-- </div> -->

                                <!-- <div class="row mb-3"> -->

                                <div class="col-md-4">
                                    <label for="list_name" class="form-label">Select list:</label>
                                    <select class="js-example-basic-multiple form-control" name="states[]" multiple="multiple">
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

                                <div class="col-md-3">
                                    <div class="form-check mt-2">
                                        <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" name="datewise" value="true">Date Wise
                                        </label>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-2"><?php echo __('Submit'); ?></button>
                                </div>

                            </div>




                        </form>

                        <div class="ibox-content mt-4">
                            <table class="footable table table-stripped" data-page-size="1000" data-filter=#filter>
                                <thead>
                                    <tr>
                                        <th>ongage_list_id</th>
                                        <th>leads_count</th>
                                        <th>created_date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    for ($i = 0; $i < count($aLeadsCount); $i++) {
                                    ?>
                                        <tr>
                                            <td><?php echo $aLeadsCount[$i]['list_name'] . ' ( ' . $aLeadsCount[$i]['list_id'] . ' )' ?></td>
                                            <td><?php echo isset($aLeadsCount[$i]['record_count']) ? $aLeadsCount[$i]['record_count'] : ""; ?></td>
                                            <td><?php echo isset($aLeadsCount[$i]['created_date']) ? $aLeadsCount[$i]['created_date'] : ""; ?></td>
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