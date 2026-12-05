<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

tl(fn()=>hash_file(filename:__FILE__));
tl(fn()=>hash_init(flags:0));
tl(fn()=>hash_update(data:'x'));
tl(fn()=>hash_final(binary:true));
tl(fn()=>preg_replace_callback_array(subject:'abc'));
tl(fn()=>preg_replace_callback_array(limit:1,pattern:['/a/'=>fn($m)=>'z']));
tl(fn()=>dir(context:null));
tl(fn()=>enum_exists(autoload:false));
tl(fn()=>hash_hmac_file(key:'k',algo:'md5'));
tl(fn()=>deflate_init(options:[]));
tl(fn()=>inflate_add(data:'x'));
tl(fn()=>call_user_func_array('hash_file',['filename'=>__FILE__]));
tl(fn()=>call_user_func_array('hash_init',['flags'=>0]));
tl(function(){$f='hash_file';return $f(...['filename'=>__FILE__]);});
tl(function(){$f='enum_exists';return $f(...['autoload'=>false]);});
tl(function(){$f=hash_file(...);return $f(...['filename'=>__FILE__]);});
tl(fn()=>hash_file('md5'));
tl(fn()=>hash_init());
tl(fn()=>strlen(hash_file(algo:'md5',filename:__FILE__)));
tl(fn()=>enum_exists(enum:'X',autoload:false));
tl(fn()=>enum_exists(autoload:false,enum:'X'));
tl(fn()=>hash_final(hash_init(algo:'md5')));
tl(fn()=>hash_final(hash_init(algo:'md5',flags:0),binary:false));
tl(fn()=>preg_replace_callback_array(subject:'abc',pattern:['/a/'=>fn($m)=>'z']));
tl(fn()=>preg_replace_callback_array(['/a/'=>fn($m)=>'z'],'aaa',limit:1));

