<?php
set_error_handler(function($n,$s,$f,$l){echo "[H:$n:$s]";return true;});
function d5(int ...$r){return json_encode($r);}
echo d5(...[1.5,'k'=>2.5]),"\n";
