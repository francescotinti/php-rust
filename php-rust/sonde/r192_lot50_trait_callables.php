<?php
set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static $sp = 1; public $ip = 2; const C = 3; private static $priv = 9;
  public static function sm($a = 1) { return [__CLASS__, __METHOD__, self::class, static::class, get_called_class(), $a]; }
  public function im() { return 1; } private static function ps() { return 'ps'; }
  public static function counter() { static $n = 0; return ++$n; } }
class U { use T; }
try { var_dump(call_user_func('T::sm')[1], call_user_func(['T', 'sm'])[1]); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(is_callable('T::sm'), is_callable(['T', 'im']), is_callable(['T', 'sm']), is_callable('T::nope')); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(array_map('T::counter', [1, 2])); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $f = T::sm(...); var_dump($f()[0]); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $f = Closure::fromCallable('T::sm'); var_dump($f()[1]); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(method_exists('T', 'sm'), method_exists('T', 'ps'), method_exists('T', 'zz'), property_exists('T', 'sp'), property_exists('T', 'ip'), property_exists('T', 'zz')); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }

