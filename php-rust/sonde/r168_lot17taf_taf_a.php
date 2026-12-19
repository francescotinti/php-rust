<?php
trait T { public function pub() {} protected function prot() {} public final function fin() {} } class Test { use T { pub as final; prot as final; fin as protected; } } foreach (["pub", "prot", "fin"] as $m) { $r = new ReflectionMethod("Test", $m); var_dump($r->isFinal(), $r->isPublic(), $r->isProtected()); } var_dump(method_exists("Test", "final"));
