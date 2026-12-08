<?php
function g(){
  $a=['k'=>'a']; $q=[1];
  set_error_handler(function($n,$s,$f,$l) use(&$a){ echo "[H:$s@$l]"; $a['k'] = 100; });

  $a['k'] .= $q; var_dump($a);
  $b=['x'=>['y'=>'b']];
  $b['x']['y'] .= $q; var_dump($b);
  $b['n'] .= $q; var_dump($b['n']);
}
g();
