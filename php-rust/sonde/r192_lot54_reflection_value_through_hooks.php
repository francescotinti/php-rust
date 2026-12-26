<?php
class Q { public int $b = 2 { set(int $v) { echo "set $v\n"; $this->b = $v * 2; } get { echo "get\n"; return $this->b + 1; } } public $virt { get => 7; set { echo "vset $value\n"; } } public $ro { get => 1; } }
$q = new Q; $r = new ReflectionProperty('Q', 'b'); $r->setValue($q, 9); var_dump($r->getValue($q), $r->getRawValue($q)); $r->setRawValue($q, 50); var_dump($r->getRawValue($q), $q->b);
$v = new ReflectionProperty('Q', 'virt'); $v->setValue($q, 1); var_dump($v->getValue($q), $v->isVirtual(), $r->isVirtual(), $r->hasHooks(), $v->hasHook(PropertyHookType::Set));
try { $v->getRawValue($q); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { (new ReflectionProperty('Q', 'ro'))->setValue($q, 1); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
var_dump(get_object_vars($q), json_encode($q)); foreach ($q as $k => $val) echo "$k=$val ";
var_dump($r->isInitialized($q), $v->isInitialized($q)); var_dump((new ReflectionClass('Q'))->getProperty('b')->getValue($q));
