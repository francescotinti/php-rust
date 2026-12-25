<?php
class A { function f() { return 'A.f'; } static function s() { return 's'; } } class B {} class A2 extends A {}
trait T { function tm() { return 'tm'; } } class U { use T; }
foreach ([[new B], [new A2], [null]] as [$o]) { try { var_dump((new ReflectionMethod('A', 'f'))->invoke($o)); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
try { var_dump((new ReflectionMethod('A', 's'))->invoke(new B), (new ReflectionMethod('A', 's'))->invoke(null)); var_dump((new ReflectionMethod('A', 'f'))->invokeArgs(new B, [])); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump((new ReflectionMethod('U', 'tm'))->invoke(new U)); var_dump((new ReflectionMethod('T', 'tm'))->invoke(new U)); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }

