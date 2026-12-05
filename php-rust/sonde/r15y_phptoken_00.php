<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$f();echo "#$n ok\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
t(fn()=>new PhpToken(pos:1));
t(fn()=>new PhpToken(...['pos'=>1]));
t(fn()=>new PhpToken(id:1));
t(fn()=>new PhpToken(...['id'=>1]));
t(fn()=>new PhpToken(id:1,zzz_unknown:1));
t(fn()=>new PhpToken(...['id'=>1,'zzz_unknown'=>1]));
t(fn()=>new PhpToken(id:1,line:1));
t(fn()=>new PhpToken(...['id'=>1,'line'=>1]));
t(fn()=>PhpToken::tokenize(flags:1));
t(fn()=>call_user_func_array('PhpToken::tokenize',['flags'=>1]));
t(fn()=>call_user_func_array(['PhpToken','tokenize'],['flags'=>1]));
t(fn()=>PhpToken::tokenize(code:1));
t(fn()=>call_user_func_array('PhpToken::tokenize',['code'=>1]));
t(fn()=>call_user_func_array(['PhpToken','tokenize'],['code'=>1]));
t(fn()=>PhpToken::tokenize(code:1,zzz_unknown:1));
t(fn()=>call_user_func_array('PhpToken::tokenize',['code'=>1,'zzz_unknown'=>1]));
t(fn()=>call_user_func_array(['PhpToken','tokenize'],['code'=>1,'zzz_unknown'=>1]));
