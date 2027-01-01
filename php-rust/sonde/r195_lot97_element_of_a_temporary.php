<?php
class A implements ArrayAccess{function offsetGet($o):mixed{return $this->r;}public $r;function offsetSet($o,$v):void{}function offsetExists($o):bool{return true;}function offsetUnset($o):void{}} $a=new A;foreach([5,null,[1,2]] as $r){$a->r=$r;try{$a[1][2]=3;}catch(Error $e){echo $e->getMessage(),"
";}try{unset($a[1][2]);}catch(Error $e){echo $e->getMessage(),"
";}try{$q=&$a[1][2];}catch(Error $e){echo $e->getMessage(),"
";}}
