<?php
$m = new WeakMap; try { echo serialize([$m]); } catch (Exception $e) { echo get_class($e), ":", $e->getMessage(), "\n"; } try { unserialize('a:1:{i:0;O:7:"WeakMap":0:{}}'); } catch (Exception $e) { echo get_class($e), ":", $e->getMessage(), "\n"; } try { var_dump(unserialize('O:13:"weakreference":0:{}')); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
