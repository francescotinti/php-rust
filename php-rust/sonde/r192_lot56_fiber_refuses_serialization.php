<?php
$f = new Fiber(function () {}); try { serialize($f); } catch (Exception $e) { echo $e->getMessage(), "|"; } try { unserialize('O:5:"Fiber":0:{}'); } catch (Exception $e) { echo $e->getMessage(), "|"; } try { clone $f; } catch (Error $e) { echo $e->getMessage(); }
