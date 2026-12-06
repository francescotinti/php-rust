<?php
function p(int|float &...$a){return $a;}
function t($f){static $n=0;$n++;echo "#$n ";echo json_encode($f(),JSON_PRESERVE_ZERO_FRACTION),"\n";}
t(function(){$v='1.5';$r=p($v);return [$r,$v];});
t(function(){$v='4.5';p($v);return $v+1;});
t(function(){$v='1e2';p($v);return $v;});
