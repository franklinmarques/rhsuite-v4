<?php

use Config\Services;

?>
<aside>
    <div id="sidebar" class="bg-default nav-collapse">

        <!-- sidebar menu start-->

        <div data-simplebar data-simplebar-auto-hide="false" class="leftside-navigation" tabindex="5000">
            <ul class="sidebar-menu" id="nav-accordion">
                <?= Services::menu() ?>
            </ul>
        </div>

        <!-- sidebar menu end-->

    </div>
</aside>
