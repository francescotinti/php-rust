<?php
class Q { public $c; } $q = new Q; $q->c = function () {}; var_export($q); echo var_export(strlen(...), true);
