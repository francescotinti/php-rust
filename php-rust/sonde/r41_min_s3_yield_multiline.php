<?php
set_error_handler(function($n,$s,$f,$l){ $bt=debug_backtrace(); echo "[", $s, "@", $l, "/", $bt[1]['function'] ?? '-', "]"; return true; });
function g1(){
  try {
    yield $u;
  } finally {
    echo '[fin]';
  }
}
function d4($g){ $out=[];
  foreach($g as $k=>$v){
    $out[]=[$k,$v];
  }
  echo json_encode($out); }
echo '#1 '; d4(g1()); echo "\n";
