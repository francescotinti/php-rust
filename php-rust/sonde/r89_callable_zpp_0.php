<?php
$a = [2, 1]; try { $r = usort($a, "nofn"); echo "#0 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#0 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("nofunc", [1]); echo "#1 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#1 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_filter([1], "nofn"); echo "#2 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#2 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_walk($a, "nofn"); echo "#3 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#3 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func("nofn"); echo "#4 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#4 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func_array("nofn", []); echo "#5 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#5 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = spl_autoload_register(5); echo "#6 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#6 ", get_class($e), ": ", $e->getMessage(), "\n"; }
