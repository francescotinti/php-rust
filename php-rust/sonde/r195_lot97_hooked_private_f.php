<?php
class A{private $p{get=>'A';} function v(){return get_object_vars($this);} function it(){foreach($this as $k=>$v)echo "$k=$v,";} function j(){return json_encode($this);}} class B extends A{public $p{get=>'B';}} class C extends A{public $p=3;} $b=new B;echo json_encode($b->v()),$b->it(),$b->j();$c=new C;echo json_encode($c->v()),$c->it(),$c->j(),$c->p;$c->p=4;echo $c->p;
