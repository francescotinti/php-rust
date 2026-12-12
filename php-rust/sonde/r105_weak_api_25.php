<?php
$m = new WeakMap; $o = new stdClass; $m[$o] = 1; var_dump(isset($m[$o]), empty($m[$o])); unset($m[$o]); var_dump(isset($m[$o]), count($m)); try { var_dump(empty($m["s"])); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
