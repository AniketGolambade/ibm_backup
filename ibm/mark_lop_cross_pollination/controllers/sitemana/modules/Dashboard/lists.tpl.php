<style>
/* Custom CSS for smaller button */
.smaller-btn {
    font-size: 12px !important; /* Adjust the font size as needed */
    padding: 3px 6px !important; /* Adjust padding as needed */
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
                                Lists Details
                                <?php
                                if (empty($aListQuery)) {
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

                        <div class="ibox-content mt-4">
                            <table class="footable table table-stripped" data-page-size="1000" data-filter=#filter>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>ongage list name</th>
                                        <th>ongage list id</th>
                                        <th>status</th>
                                        <th>daily cap limit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach($aListQuery as $key => $aListData){
                                    // for ($i = 0; $i < count($aListQuery); $i++) {
                                        $isActive = $aListData['activated'] == 1 ? true : false;
                                        $buttonClass = $isActive ? 'btn-success' : 'btn-danger';
                                    ?>
                                        <tr>
                                            <td><?php echo $key + 1 ?></td>
                                            <td><?php echo $aListData['list_name'] ?></td>
                                            <td><?php echo isset($aListData['list_id']) ? $aListData['list_id'] : 0; ?></td>
                                            <td>
                                                <label class="switch">
                                                    <input type="checkbox" class="toggle-list" data-list-id="<?php echo $aListData['list_id']; ?>" <?php echo $isActive ? 'checked' : ''; ?>>
                                                    <span class="slider round"></span>
                                                </label>
                                            </td>
                                            <td>      
                                                <input type="number" class="dailycap" style="width: 100px;" value="<?php echo $aListData['daily_cap'] ?>"/>
                                                <button type="submit" class="btn btn-primary smaller-btn listBtn" data-list-id="<?php echo $aListData['list_id']; ?>">Daily cap update</button>
                                            </td>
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
