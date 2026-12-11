<?php
abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map(true, [1]); echo "#42 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#42 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("", [1]); echo "#43 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#43 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("K::", [1]); echo "#44 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#44 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("::sm", [1]); echo "#45 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#45 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("NoClass::m", [1]); echo "#46 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#46 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([new Mg, "zz"], [1]); echo "#47 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#47 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("Mg::zz", [1]); echo "#48 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#48 ", get_class($e), ": ", $e->getMessage(), "\n"; }
