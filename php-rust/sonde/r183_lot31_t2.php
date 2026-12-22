<?php
trait T {} try { new T; } catch (Error $e) { echo $e->getMessage(); }
