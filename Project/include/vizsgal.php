<?php
    switch($_GET["menu"] ?? 0)
    {
        case 1:
        default:
            include("include/jarmuosszeallitas.php");
            break;
        case 2:
            include("include/mentett_vonatok.php");
            break;
        case 3:
            include("include/adminFelulet.php");
            break;
    }

?>