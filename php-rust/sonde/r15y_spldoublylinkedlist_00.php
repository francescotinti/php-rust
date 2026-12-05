<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$f();echo "#$n ok\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
t(fn()=>(new SplDoublyLinkedList)->unshift(value:1));
t(fn()=>call_user_func_array([new SplDoublyLinkedList,'unshift'],['value'=>1]));
t(function(){$c=[new SplDoublyLinkedList,'unshift'];return $c(...['value'=>1]);});
t(fn()=>(new SplDoublyLinkedList)->unshift(value:1));
t(fn()=>call_user_func_array([new SplDoublyLinkedList,'unshift'],['value'=>1]));
t(function(){$c=[new SplDoublyLinkedList,'unshift'];return $c(...['value'=>1]);});
t(fn()=>(new SplDoublyLinkedList)->unshift(value:1,zzz_unknown:1));
t(fn()=>call_user_func_array([new SplDoublyLinkedList,'unshift'],['value'=>1,'zzz_unknown'=>1]));
t(function(){$c=[new SplDoublyLinkedList,'unshift'];return $c(...['value'=>1,'zzz_unknown'=>1]);});
t(fn()=>(new SplDoublyLinkedList)->offsetSet(value:1));
t(fn()=>call_user_func_array([new SplDoublyLinkedList,'offsetSet'],['value'=>1]));
t(function(){$c=[new SplDoublyLinkedList,'offsetSet'];return $c(...['value'=>1]);});
t(fn()=>(new SplDoublyLinkedList)->offsetSet(index:1));
t(fn()=>call_user_func_array([new SplDoublyLinkedList,'offsetSet'],['index'=>1]));
t(function(){$c=[new SplDoublyLinkedList,'offsetSet'];return $c(...['index'=>1]);});
t(fn()=>(new SplDoublyLinkedList)->offsetSet(index:1,zzz_unknown:1));
t(fn()=>call_user_func_array([new SplDoublyLinkedList,'offsetSet'],['index'=>1,'zzz_unknown'=>1]));
t(function(){$c=[new SplDoublyLinkedList,'offsetSet'];return $c(...['index'=>1,'zzz_unknown'=>1]);});
t(fn()=>(new SplDoublyLinkedList)->add(value:1));
t(fn()=>call_user_func_array([new SplDoublyLinkedList,'add'],['value'=>1]));
t(function(){$c=[new SplDoublyLinkedList,'add'];return $c(...['value'=>1]);});
t(fn()=>(new SplDoublyLinkedList)->add(index:1));
t(fn()=>call_user_func_array([new SplDoublyLinkedList,'add'],['index'=>1]));
t(function(){$c=[new SplDoublyLinkedList,'add'];return $c(...['index'=>1]);});
t(fn()=>(new SplDoublyLinkedList)->add(index:1,zzz_unknown:1));
t(fn()=>call_user_func_array([new SplDoublyLinkedList,'add'],['index'=>1,'zzz_unknown'=>1]));
t(function(){$c=[new SplDoublyLinkedList,'add'];return $c(...['index'=>1,'zzz_unknown'=>1]);});
