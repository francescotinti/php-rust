<?php
$map = new WeakMap; try { serialize($map); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { unserialize('C:7:"WeakMap":0:{}'); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { unserialize('O:7:"WeakMap":0:{}'); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
