<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">openfi</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item active">
                    <a class="nav-link" href="<?php echo getConfig('siteUrl').'/Dashboard/index'?>">Dashboard <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo getConfig('siteUrl').'/Dashboard/listsdetails'?>">Lists Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo getConfig('siteUrl').'/Dashboard/sunsettedreport'?>">Sunsetted Reports</a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link" href="<?php echo getConfig('siteUrl').'/Dashboard/setting'?>">Settings</a>
                </li> -->
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link logout-link" href="<?php echo getConfig('siteUrl').'/users/logout'?>">Log Out</a>
                </li>
            </ul>
        </div>
    </nav>