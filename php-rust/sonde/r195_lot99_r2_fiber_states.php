<?php
function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
function sus(){Fiber::suspend(1);}
$f=new Fiber(function($a){sus();return 2;});$r=new ReflectionFiber($f);
try{$r->getTrace();}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
try{var_dump($r->getExecutingLine());}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
$f->start("arg");show($r->getTrace());show($r->getTrace(DEBUG_BACKTRACE_IGNORE_ARGS));var_dump($r->getExecutingLine(),basename($r->getExecutingFile()));
$f->resume();try{show($r->getTrace());}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
try{var_dump($r->getExecutingLine());}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
