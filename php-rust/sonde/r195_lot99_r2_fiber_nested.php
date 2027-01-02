<?php
function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
function f(){Fiber::suspend();}
function g(){(new Fiber(function(){global $f;show((new ReflectionFiber($f))->getTrace());}))->start();}
$f=new Fiber(function(){f();g();});$f->start();$f->resume();
