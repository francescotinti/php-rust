<?php
try { echo Nope::{5}; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { echo Nope::{[]}; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
