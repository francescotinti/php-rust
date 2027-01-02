<?php
function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
function a($x){show(debug_backtrace());}
function b(){a(1);}
b();
$g=(function(){yield 1;show(debug_backtrace());yield 2;})();foreach($g as $v);
$f=new Fiber(function(){show(debug_backtrace());});$f->start();
