<?php
class E implements ArrayAccess{ function offsetExists($k):bool{return true;} function offsetGet($k):mixed{ throw new RuntimeException('no such id'); } function offsetSet($k,$v):void{} function offsetUnset($k):void{} }
$e=new E; $h=new stdClass; $h->e=$e;
foreach([fn()=>$e['s'].='x', fn()=>$h->e['s'].='x', fn()=>$e['s']+=1, fn()=>$h->e['s']+=1, fn()=>$h->e['a']['b'].='x', fn()=>$e['s']++,fn()=>$h->e['s']++] as $i=>$f){
 try{ $f(); }catch(RuntimeException $x){ echo "$i RuntimeException\n"; }catch(Error $x){ echo "$i Error: ",$x->getMessage()," / previous: ",get_class($x->getPrevious()),"\n"; } }
