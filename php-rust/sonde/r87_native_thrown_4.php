<?php
try { array_chunk([1], 0); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; } try { strlen(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; } try { array_map("strlen", [[]]); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; }
