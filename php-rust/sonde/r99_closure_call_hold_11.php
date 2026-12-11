<?php
echo spl_object_id(function () {}), spl_object_id(fn() => 1), spl_object_id(strlen(...));
