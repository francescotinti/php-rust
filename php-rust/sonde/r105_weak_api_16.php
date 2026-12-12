<?php
$map = new WeakMap; try { var_dump($map->count(), isset($map[new stdClass]), empty($map[new stdClass])); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { unset($map[new stdClass]); echo "ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
