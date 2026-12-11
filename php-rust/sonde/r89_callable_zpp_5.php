<?php
abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map("static::x", [1]); echo "#35 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#35 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([1, "x"], [1]); echo "#36 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#36 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["K", 2], [1]); echo "#37 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#37 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["a" => "K", "b" => "sm"], [1]); echo "#38 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#38 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([], [1]); echo "#39 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#39 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(new stdClass, [1]); echo "#40 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#40 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(1.5, [1]); echo "#41 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#41 ", get_class($e), ": ", $e->getMessage(), "\n"; }
