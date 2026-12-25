<?php
set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static $sp = 1; public $ip = 2; const C = 3; private static $priv = 9;
  public static function sm($a = 1) { return [__CLASS__, __METHOD__, self::class, static::class, get_called_class(), $a]; }
  public function im() { return 1; } private static function ps() { return 'ps'; }
  public static function counter() { static $n = 0; return ++$n; } }
class U { use T; }
try { var_dump(T::$sp); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { T::$sp = 5; var_dump(T::$sp, U::$sp); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::$nope); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::$priv); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::$ip); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $n = 'T'; var_dump($n::$sp); var_dump(isset(T::$sp), isset(T::$zz)); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { T::$sp .= 'x'; var_dump(T::$sp); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }

