<?php
$a = [2, 1]; try { $r = is_callable("STRLEN"); echo "#7 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#7 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = is_callable("TRIM"); echo "#8 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#8 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = function_exists("STRLEN"); echo "#9 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#9 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("Array_Sum", [[1, 2]]); echo "#10 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#10 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = usort($a, "STRCMP"); echo "#11 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#11 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("IS_INT", [1]); echo "#12 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#12 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("Get_Class", [new stdClass]); echo "#13 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#13 ", get_class($e), ": ", $e->getMessage(), "\n"; }
