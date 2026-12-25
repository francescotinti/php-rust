<?php
set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static $sp = 1; public $ip = 2; const C = 3; private static $priv = 9;
  public static function sm($a = 1) { return [__CLASS__, __METHOD__, self::class, static::class, get_called_class(), $a]; }
  public function im() { return 1; } private static function ps() { return 'ps'; }
  public static function counter() { static $n = 0; return ++$n; } }
class U { use T; }
$r = new ReflectionClass('T');
try { var_dump(array_map(fn($m) => $m->class . '::' . $m->name, $r->getMethods()), array_map(fn($p) => $p->class . '::' . $p->name, $r->getProperties())); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump($r->hasMethod('sm'), $r->hasMethod('zz'), $r->hasProperty('ip'), $r->getProperty('ip')->getDefaultValue(), $r->getMethod('im')->isAbstract(), $r->getMethod('sm')->isStatic(), $r->getStaticProperties(), $r->getDefaultProperties()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump($r->getConstants(), $r->getConstant('C'), $r->hasConstant('C'), $r->hasConstant('Z'), (new ReflectionClassConstant('T', 'C'))->getValue(), $r->getReflectionConstant('C')->getDeclaringClass()->getName()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump((new ReflectionMethod('T', 'sm'))->invoke(null)[0], $r->getMethod('sm')->getClosure()()[1], (new ReflectionProperty('T', 'ip'))->class, (new ReflectionClass('U'))->getMethod('sm')->class); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump($r->isTrait(), $r->isInstantiable(), $r->isAbstract(), $r->getModifiers(), $r->isInterface(), $r->isFinal(), $r->getName(), $r->getStartLine(), $r->getEndLine()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $r->newInstanceWithoutConstructor(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $r->getMethod('zz'); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }

