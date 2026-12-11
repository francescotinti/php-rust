<?php
$a = [2, 1]; try { $r = array_reduce([1], "nofn"); echo "#7 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#7 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = uasort($a, "nofn"); echo "#8 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#8 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = uksort($a, "nofn"); echo "#9 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#9 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = preg_replace_callback("/a/", "nofn", "a"); echo "#10 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#10 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([new stdClass, "nomethod"], [1]); echo "#11 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#11 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("stdClass::nomethod", [1]); echo "#12 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#12 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["NoClass", "m"], [1]); echo "#13 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#13 ", get_class($e), ": ", $e->getMessage(), "\n"; }
