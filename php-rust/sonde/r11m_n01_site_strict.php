<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

require __DIR__.'/n_lib_weak.inc'; require __DIR__.'/n_lib_strict.inc'; require __DIR__.'/n_lib_ns_strict.inc';
function l_int(int $a,string $b='d'){return var_export($a,true).'/'.var_export($b,true);}
function l_fs(float|string $a){return var_export($a,true);}
function l_ret($a):int{return $a;}
foreach(['call_user_func_array','w_cufa','s_cufa','w_spread','s_spread','NS\\cufa_unq','NS\\cufa_fq','NS\\spread','WL::cufa','SL::cufa'] as $via){
 foreach(['l_int','w_int','s_int','NS\\nsint'] as $fn){
  t(fn()=>$via.'>'.$fn.'='.$via($fn,['a'=>'5']));
  t(fn()=>$via.'>'.$fn.'='.$via($fn,['b'=>6,'a'=>7]));
 }
 t(fn()=>$via.'>fs='.$via('l_fs',['a'=>5]).$via('w_fs',['a'=>5]).$via('s_fs',['a'=>5]));
 t(fn()=>$via.'>WL::m='.$via([new WL,'m'],['a'=>'5']).$via('WL::s',['a'=>5]).$via(new WL,['a'=>'7']));
 t(fn()=>$via.'>SL::m='.$via([new SL,'m'],['a'=>'5']));
 t(fn()=>$via.'>SL::s='.$via('SL::s',['a'=>5]).$via(new SL,['a'=>7]));
 t(fn()=>$via.'>SL()='.$via(new SL,['a'=>'7']));
 t(fn()=>$via.'>ret='.$via('l_ret',['a'=>'5']).$via('w_ret',['a'=>'5']).$via([new WL,'ret'],['a'=>'5']));
 t(fn()=>$via.'>sret='.$via('s_ret',['a'=>'5']));
 t(fn()=>$via.'>clos='.$via(fn(int $a)=>var_export($a,true),['a'=>'5']));
 t(fn()=>$via.'>builtin='.$via('str_repeat',['string'=>'ab','times'=>'2']).$via('strlen',['string'=>5]));
}
t(fn()=>(new WL)->ocufa(['a'=>'5']));
t(fn()=>(new SL)->ocufa(['a'=>'5']));
t(fn()=>NS\cuf_unq('l_int','5'));
t(fn()=>NS\map_unq('l_int',['5']));
t(fn()=>e());

