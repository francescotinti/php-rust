<?php
interface I {} interface J extends I {} class X implements J {} class Y extends X {} $y = new Y; var_dump($y instanceof I, class_exists('Y', false));
