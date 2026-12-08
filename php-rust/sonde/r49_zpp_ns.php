<?php declare(strict_types=1);
namespace Foo;
function t($f){ static $n=0; echo "#",++$n," "; try { echo \json_encode($f()); } catch(\Throwable $e){ echo \get_class($e),':',$e->getMessage(); } echo "\n"; }
function typed(int $a){ return $a; }
t(fn() => call_user_func('strlen', false));
t(fn() => \call_user_func('strlen', false));
t(fn() => call_user_func_array('strlen', [5]));
t(fn() => \call_user_func_array('strlen', [5]));
t(fn() => call_user_func('Foo\typed', '5'));
t(fn() => \call_user_func('Foo\typed', '5'));
t(fn() => call_user_func('str_repeat', 'a', '2'));
t(fn() => \strlen(5));
t(fn() => strlen(5));
t(fn() => \htmlentities('a &lt; <', double_encode: false));
t(fn() => \htmlentities('a &lt; &bogus; <', \ENT_QUOTES, 'UTF-8', false));
t(fn() => \htmlentities('a &lt;', \ENT_QUOTES, 'UTF-8', true));
