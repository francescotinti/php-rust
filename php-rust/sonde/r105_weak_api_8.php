<?php
$o = new stdClass; $wr = WeakReference::create($o); try { serialize($wr); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { var_dump(unserialize('O:13:"WeakReference":0:{}')); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { serialize([1, [$wr]]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
