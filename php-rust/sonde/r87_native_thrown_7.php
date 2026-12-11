<?php
try { json_decode("{", flags: JSON_THROW_ON_ERROR); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } try { unserialize(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; } try { $r = new ReflectionClass("Nope"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
