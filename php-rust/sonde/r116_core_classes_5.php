<?php
try { class X extends Deprecated {} } catch (Throwable $e) { echo $e->getMessage(); }
