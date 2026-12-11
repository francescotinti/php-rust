<?php
abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map("K::sm::x", [1]); echo "#56 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#56 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(fn($x) => $x, [1]); echo "#57 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#57 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("is_int", [1]); echo "#58 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#58 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("count", [[1]]); echo "#59 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#59 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("exit", []); echo "#60 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#60 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("isset", [1]); echo "#61 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#61 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("echo", [1]); echo "#62 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#62 ", get_class($e), ": ", $e->getMessage(), "\n"; }
