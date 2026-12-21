<?php
enum E { case A; } var_dump(unserialize('E:3:"E:A";', ["allowed_classes" => false]));
