<?php
echo $u; echo $u; ini_set("ignore_repeated_errors","1"); echo $u; echo $u; function f(){ echo $w; } f(); f(); echo $u; @trigger_error("q"); trigger_error("q"); trigger_error("q"); var_dump(error_get_last()["message"]); ini_set("ignore_repeated_source","1"); echo $w; f(); trigger_error("z");
trigger_error("z"); ini_set("ignore_repeated_errors","0"); trigger_error("z"); trigger_error("z");
