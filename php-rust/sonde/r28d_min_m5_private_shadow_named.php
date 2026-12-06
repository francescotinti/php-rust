<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class A{ private function m($pa=0){ return ['A::m',$pa]; } function mk(){ return $this->m(...); } function fc(){ return Closure::fromCallable([$this,'m']); } }
class B extends A{ public function m($pb=0){ return ['B::m',$pb]; } }
t('#1 fcc named', fn()=>((new B)->mk())(...['pa'=>1]));
t('#2 fcc cufa', fn()=>call_user_func_array((new B)->mk(),['pa'=>1]));
t('#3 fromCallable named', fn()=>((new B)->fc())(...['pa'=>1]));
t('#4 fcc positional', fn()=>((new B)->mk())(1));
