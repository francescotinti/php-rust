<?php
class P { function __construct() {} }
class C extends P { #[\Override] function __construct() {} }
