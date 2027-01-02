<?php
function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
function foo(){yield 1;yield 2;}
function bar(){yield from foo();}
function baz(){yield from bar();}
$g=baz();$r=new ReflectionGenerator($g);
show($r->getTrace());
$g->valid();show($r->getTrace());
$g->next();show($r->getTrace());
$g->next();try{show($r->getTrace());}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
