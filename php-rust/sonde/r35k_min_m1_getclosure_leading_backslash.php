<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { static function s() { return 's'; } function m() { return 'm'; } private function p() { return 'p'; } }
class B extends A { }
t('1[RM(\\A,s)->getClosure()()]', fn() => (new ReflectionMethod('\\A', 's'))->getClosure()());
t('2[RM(\\A,m)->getClosure(obj)()]', fn() => (new ReflectionMethod('\\A', 'm'))->getClosure(new A)());
t('3[RM(\\A,p)->getClosure(obj)()]', fn() => (new ReflectionMethod('\\A', 'p'))->getClosure(new B)());
t('4[RM(\\B,s)->getClosure()()]', fn() => (new ReflectionMethod('\\B', 's'))->getClosure()());
t('5[RM(\\A,m)->class]', fn() => (new ReflectionMethod('\\A', 'm'))->class);
t('6[RM(\\A,m)->invoke]', fn() => (new ReflectionMethod('\\A', 'm'))->invoke(new A));
t('7[RM(\\A::s)->getClosure]', fn() => ReflectionMethod::createFromMethodName('\\A::s')->getClosure()());
t('8[array_map getClosure]', fn() => array_map((new ReflectionMethod('\\A', 's'))->getClosure(), [1]));
t('9[RM(\\A,m)->getClosure(wrong)]', fn() => (new ReflectionMethod('\\A', 'm'))->getClosure(new stdClass));
