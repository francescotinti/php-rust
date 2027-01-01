<?php
class MyDateTimeZone extends DateTimeZone {
    public static function listIdentifiers(int $timezoneGroup = DateTimeZone::ALL, ?string $countryCode = null): string { return ""; }
}
echo "ok\n";
