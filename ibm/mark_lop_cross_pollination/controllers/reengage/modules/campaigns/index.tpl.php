<div id="wrapper">
    <div class="gray-bg">
    <div class="wrapper wrapper-content animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <h5>
                        <?php
                        echo "<a class='btn btn-primary me-2' href='".getconfig('siteUrl')."/campaigns/add'>".__('add_campaign')."</a>";
                        echo "<a class='btn btn-danger' href='".getconfig('siteUrl')."/users/logout'>".__('logout')."</a>";

                        if(empty($aCampaignsQuery))
                        {
                            $msg = "No Record found";
                            echo "</br></br>";
                            echo $msg;
                        }
                    ?>
                    <?php
                        if ($oSession->getSession('sDisplayMessage'))           
                        {
                    ?>
                            <div class="row-fluid">
                                <div class="span12">                                     
                                   <div class="alert alert-success">                       
                                       <strong>
                                            <?php
                                                echo $oSession->getSession('sDisplayMessage', 1);
                                            ?>
                                       </strong>
                                   </div>
                               </div>                                   
                            </div>
                    <?php
                        }
                     ?>
                 </h5>
                </div>
                <div class="ibox-content">
                <table class="footable table table-stripped" data-page-size="1000" data-filter=#filter>
                        <thead>
                        <tr>
                            <th data-toggle="true">id_campaign</th>
                            <th>title</th>
                            <th>file</th>
                            <th>ongage_list_id</th>
                            <th>quota</th>
                            <th>processed</th>
                            <th>total</th>
                            <th>priority</th>
                            <th>message_id</th>
                            <th>connection_id</th>
                            <th>vid</th>
                            <th>status</th>
                            <th>action</th>
                            
                        </tr>
                        </thead>
                         <?php
                            for($i=0;$i< count($aCampaignsQuery);$i++)
                            {
                                $sTotal = $aCampaignsQuery[$i]['total'];
                        ?>
                        <tbody>
                            <tr>
                                <td><?php echo $aCampaignsQuery[$i]['id_campaign'] ?></td>
                                <td><?php echo $aCampaignsQuery[$i]['title'] ?></td>
                                <td><a href="<?php echo getconfig('siteUrl')."/uploads/".$aCampaignsQuery[$i]['file']?>" download="<?php echo $aCampaignsQuery[$i]['file']?>"><i class="fa fa-file" aria-hidden="true"></i></a></td>
                                <td><?php echo $aCampaignsQuery[$i]['ongage_list_id'] ?></td>
                                <td><?php echo $aCampaignsQuery[$i]['quota'] ?></td>
                                <td><?php echo $aCampaignsQuery[$i]['processed'] ?></td>
                                <td><?php echo $sTotal ?></td>
                                <td><?php echo $aCampaignsQuery[$i]['priority'] ?></td>
                                <td><?php echo $aCampaignsQuery[$i]['message_id'] ?></td>
                                <td><?php echo $aCampaignsQuery[$i]['connection_id'] ?></td>
                                <td><?php echo $aCampaignsQuery[$i]['vid'] ?></td>
                                <td><?php echo $aCampaignsQuery[$i]['status'] ?></td>
                                
                                <td>
                                    <?php 
                                        if($aCampaignsQuery[$i]['activated'] == 1)
                                        {
                                            echo "<a href='".getconfig('siteUrl')."/campaigns/changestatus?id_campaign=".$aCampaignsQuery[$i]['id_campaign']."&activity=0'>".__('<i class="fa fa-pause" aria-hidden="true"></i>')."</a>&nbsp;"; 
                                        }
                                        else
                                        {
                                            echo "<a href='".getconfig('siteUrl')."/campaigns/changestatus?id_campaign=".$aCampaignsQuery[$i]['id_campaign']."&activity=1'>".__('<i class="fa fa-play" aria-hidden="true"></i>')."</a>&nbsp;";
                                        }
                                    ?>
                                    <?php echo "<a href='".getconfig('siteUrl')."/campaigns/delete?id_campaign=".$aCampaignsQuery[$i]['id_campaign']."'>".__('<i class="fa fa-trash-o" aria-hidden="true"></i>')."</a>"; ?>
                                    <?php echo "<a href='".getconfig('siteUrl')."/campaigns/edit?id_campaign=".$aCampaignsQuery[$i]['id_campaign']."'>".__('<i class="fa fa-edit" aria-hidden="true"></i>')."</a>"; ?>
                                </td>
                                
                            </tr>
                             <?php
                                }
                                $oCampaigns = new campaigns();
                                $aCampaignsQuery = $oCampaigns->select($sTableName,  $aFields, $condition);
                           ?>
                        </tfoot>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<!-- <script>
    function autoRefresh() {
        window.location = window.location.href;
    }
    setInterval('autoRefresh()', 10000);
</script> -->
