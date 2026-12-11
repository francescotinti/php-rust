<?php
abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map(new K, [1]); echo "#49 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#49 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("K::sm", [1]); echo "#50 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#50 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("\\strlen", ["ab"]); echo "#51 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#51 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("STRLEN", ["ab"]); echo "#52 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#52 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = usort($a, null); echo "#53 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#53 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_filter([1], null); echo "#54 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#54 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func([new K, "nope"]); echo "#55 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#55 ", get_class($e), ": ", $e->getMessage(), "\n"; }
