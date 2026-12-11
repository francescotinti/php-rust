<?php
$a = [2, 1]; $s = "1"; try { $r = @spl_autoload_register(null, true, false, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @method_exists("A", "b", "c"); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
