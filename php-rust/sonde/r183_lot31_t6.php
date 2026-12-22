<?php
trait T {} function f(T $x){} try { f(new stdClass); } catch (TypeError $e) { echo $e->getMessage(); }
