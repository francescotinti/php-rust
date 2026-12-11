<?php
$a = [2, 1]; try { $r = array_map(5, [1]); echo "#14 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#14 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = usort($a, [1, 2, 3]); echo "#15 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#15 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = register_shutdown_function("nofn"); echo "#16 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#16 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = set_error_handler("nofn"); echo "#17 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#17 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = set_exception_handler("nofn"); echo "#18 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#18 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = is_callable("nofn"); echo "#19 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#19 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(null, [1]); echo "#20 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#20 ", get_class($e), ": ", $e->getMessage(), "\n"; }
