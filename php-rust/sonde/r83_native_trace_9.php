<?php
try { new DateTime("garbage"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
