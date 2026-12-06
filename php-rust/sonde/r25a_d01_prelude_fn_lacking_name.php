<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
$GLOBALS['d']=new DateTime('2020-01-01');$GLOBALS['e']=new DateTime('2020-01-05');
t(fn()=>call_user_func_array('date_diff',['baseObject'=>$GLOBALS['d'],'targetObject'=>$GLOBALS['e']])->days);
t(fn()=>call_user_func_array('date_diff',['targetObject'=>$GLOBALS['e'],'baseObject'=>$GLOBALS['d']])->days);
t(fn()=>call_user_func_array('date_diff',['baseObject'=>$GLOBALS['d'],$GLOBALS['e']])->days);
t(fn()=>(function(){$f='date_diff';return $f(...['baseObject'=>$GLOBALS['d']],...[$GLOBALS['e']])->days;})());
t(fn()=>(function(){$f='date_diff';return $f(...['baseObject'=>$GLOBALS['d']],...['baseObject'=>$GLOBALS['e']])->days;})());
t(fn()=>(function(){$f='date_diff';return $f(...['baseObject'=>$GLOBALS['d'],$GLOBALS['e']])->days;})());
t(fn()=>(function(){$f='date_diff';return $f(...['bogus'=>$GLOBALS['d']],...['bogus'=>$GLOBALS['e']])->days;})());
t(fn()=>(function(){$f='date_diff';return $f(...['base'=>$GLOBALS['d']],...['target'=>$GLOBALS['e']])->days;})());
t(fn()=>(function(){$f='date_diff';return $f(...['base'=>$GLOBALS['d']],...['base'=>$GLOBALS['e']])->days;})());
t(fn()=>date_diff(...['baseObject'=>$GLOBALS['d'],'targetObject'=>$GLOBALS['e']])->days);
t(fn()=>date_diff(baseObject:$GLOBALS['d'],targetObject:$GLOBALS['e'])->days);
t(fn()=>date_diff(...['baseObject'=>$GLOBALS['d']],...[$GLOBALS['e']])->days);
t(fn()=>date_diff($GLOBALS['d'],...['targetObject'=>$GLOBALS['e']])->days);
t(fn()=>date_diff($GLOBALS['d'],...['targetObject'=>$GLOBALS['e'],'absolute'=>true])->days);
t(fn()=>call_user_func_array('xml_error_string',['error_code'=>1]));
t(fn()=>call_user_func_array('xml_error_string',['code'=>1]));
t(fn()=>call_user_func_array('xml_error_string',['error_code'=>1,2]));
t(fn()=>(function(){$f='xml_error_string';return $f(...['error_code'=>1],...['error_code'=>2]);})());
t(fn()=>(function(){$f='xml_error_string';return $f(...['error_code'=>1,2]);})());
t(fn()=>(function(){$f=xml_error_string(...);return $f(...['error_code'=>1],...[2]);})());
t(fn()=>call_user_func_array('hash_init',['algo'=>'md5','options'=>[]])::class);
t(fn()=>call_user_func_array('hash_init',['options'=>[],'algo'=>'md5'])::class);
t(fn()=>(function(){$f='hash_init';return $f(...['algo'=>'md5'],...['options'=>[]],...['options'=>[]])::class;})());
t(fn()=>(function(){$f='hash_init';return $f(...['options'=>[],'md5'])::class;})());
t(fn()=>call_user_func_array('hash_file',['algo'=>'md5','filename'=>__FILE__,'options'=>[]])===md5_file(__FILE__));
t(fn()=>call_user_func_array('hash_file',['options'=>[],'algo'=>'md5','filename'=>__FILE__])===md5_file(__FILE__));
t(fn()=>call_user_func_array('is_countable',['value'=>[1],'value2'=>1]));
t(fn()=>call_user_func_array('is_countable',['v'=>[1]]));
t(fn()=>call_user_func_array('enum_exists',['autoload'=>false,'enum'=>'X']));
t(fn()=>array_map('is_countable',['value'=>[1]]));
t(fn()=>array_map(fn($x)=>call_user_func_array('is_countable',$x),[['value'=>1],['q'=>[]]]));
t(fn()=>(function(){$f='date_create';return $f(...['datetime'=>'2020-01-01'],...['datetime'=>'2021-01-01'])->format('Y');})());
t(fn()=>(function(){$f='date_create';return $f(...['datetime'=>'2020-01-01','x'=>1,5])->format('Y');})());
t(fn()=>(function(){$f='date_create';return $f(...['x'=>1,5])->format('Y');})());
t(fn()=>(function(){$f='date_create';return $f(...['x'=>1],...['x'=>5])->format('Y');})());
