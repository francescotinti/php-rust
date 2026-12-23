<?php
class T { public int|false $p = false; public string|false $s = false; } $t = new T; $t->p = "12"; $t->s = 5; var_dump($t); $t->p++; var_dump($t->p); try { $t->p = "x"; } catch (TypeError $e) { echo $e->getMessage(); } try { $t->p = true; var_dump($t->p); } catch (TypeError $e) { echo $e->getMessage(); }
