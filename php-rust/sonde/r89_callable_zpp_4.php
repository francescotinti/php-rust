<?php
abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map("K::pv", [1]); echo "#28 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#28 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["K", "pt"], [1]); echo "#29 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#29 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("K::im", [1]); echo "#30 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#30 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["K", "im"], [1]); echo "#31 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#31 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([new K, "pv"], [1]); echo "#32 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#32 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("self::x", [1]); echo "#33 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#33 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("parent::x", [1]); echo "#34 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#34 ", get_class($e), ": ", $e->getMessage(), "\n"; }
