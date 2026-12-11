<?php
error_reporting(0); try { printf(); echo "#56 none\n"; } catch (Throwable $e) { echo "#56 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { str_replace(); echo "#57 none\n"; } catch (Throwable $e) { echo "#57 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; }
