<?php
function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
$f=new Fiber(function(){$r=new ReflectionFiber(Fiber::getCurrent());show($r->getTrace());var_dump($r->getExecutingLine());Fiber::suspend();});$f->start();echo "done\n";
