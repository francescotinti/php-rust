<?php
function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

abstract class Ab {} interface If_ {} trait Tr {} enum En { case A; }
class Priv { private function __construct() {} } class Prot { protected function __construct() {} } class Pub { public function __construct() {} } class None {}
class NoClone { private function __clone() {} } class Kid extends Priv {} final class Fin {}
foreach (['Ab', 'If_', 'Tr', 'En', 'Priv', 'Prot', 'Pub', 'None', 'NoClone', 'Kid', 'Fin', 'stdClass', 'ArrayObject', 'Closure', 'Iterator'] as $c) {
    $r = new ReflectionClass($c); echo $c, ' ', var_export($r->isInstantiable(), true), ' ', var_export($r->isCloneable(), true), "\n";
}
