<?php
set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static $sp = 1; public $ip = 2; const C = 3; private static $priv = 9;
  public static function sm($a = 1) { return [__CLASS__, __METHOD__, self::class, static::class, get_called_class(), $a]; }
  public function im() { return 1; } private static function ps() { return 'ps'; }
  public static function counter() { static $n = 0; return ++$n; } }
class U { use T; }
T::sm(); T::$sp;
try { var_dump(class_exists('T'), trait_exists('T'), interface_exists('T'), in_array('T', get_declared_classes()), in_array('T', get_declared_traits()), new U instanceof T, is_subclass_of('U', 'T'), get_parent_class('T'), class_implements('T')); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { new T; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::C); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { function f(T $x) {} f(new U); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump((new ReflectionClass('U'))->getTraitNames(), U::sm()[0], U::$sp, get_class_vars('U')); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }

