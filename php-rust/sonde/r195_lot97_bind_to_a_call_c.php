<?php
class P{function __call($n,$a){var_dump($a);}static function __callStatic($n,$a){var_dump($a);}} $x=1;$p=new P;call_user_func_array([$p,'b'],[&$x]);call_user_func([$p,'b'],$x);call_user_func_array('P::z',[&$x]);$p->b(...[&$x]);$f=[$p,'u'];$f(...[&$x]);call_user_func_array([$p,'b'],[$x]);
