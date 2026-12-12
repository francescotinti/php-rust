<?php
$map = new WeakMap; try { $map->prop = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { $map->prop[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { $r =& $map->prop; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
