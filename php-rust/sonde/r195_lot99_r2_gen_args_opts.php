<?php
function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
class K{function m($a,$b){yield $a;yield $b;}}
$g=(new K)->m(1,"x");$g->current();$r=new ReflectionGenerator($g);
show($r->getTrace());show($r->getTrace(DEBUG_BACKTRACE_PROVIDE_OBJECT));show($r->getTrace(DEBUG_BACKTRACE_IGNORE_ARGS));
var_dump($r->getExecutingLine(),basename($r->getExecutingFile()),get_class($r->getThis()),$r->getFunction()->getName());
