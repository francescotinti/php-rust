<?php
$a = [2, 1]; try { $r = array_map("TRIM", [" a"]); echo "#0 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#0 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func("STRLEN", "ab"); echo "#1 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#1 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func("Trim", " a"); echo "#2 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#2 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = (function () { $f = "StrLen"; return $f("ab"); })(); echo "#3 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#3 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = (function () { $f = "TRIM"; return $f(" a"); })(); echo "#4 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#4 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("Count", [[1]]); echo "#5 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#5 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("STRVAL", [1]); echo "#6 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#6 ", get_class($e), ": ", $e->getMessage(), "\n"; }
