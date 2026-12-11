<?php
$a = [2, 1]; try { $r = header_register_callback("nofn"); echo "#21 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#21 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = register_tick_function("nofn"); echo "#22 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#22 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_walk_recursive($a, "nofn"); echo "#23 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#23 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = forward_static_call("nofn"); echo "#24 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#24 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = func_overload_x(); echo "#25 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#25 ", get_class($e), ": ", $e->getMessage(), "\n"; }
