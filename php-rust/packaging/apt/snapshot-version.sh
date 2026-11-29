#!/bin/sh
# Gives a CI build of the Debian packages a snapshot version: a new entry
# on top of debian/changelog,
#
#   <changelog version>+git<commit time, UTC>.<short sha>
#
# "+" sorts after the version it builds on and before any later one
# (0.1.0+git20261129054500.abc1234 < 0.1.1), and the commit time only
# grows along a branch, so apt sees every later build as an upgrade.
# The scheme follows the one Bernd Zeimetz uses in dayz-server-operator
# (commit time in place of the commit count, so a shallow clone is enough).
#
#   sh packaging/apt/snapshot-version.sh     (in a git checkout)
set -eu

cd "$(dirname "$0")/../.."
top=$(dpkg-parsechangelog -S Version)
sha=$(git rev-parse --short=7 HEAD)
stamp=$(TZ=UTC git log -1 --format=%cd --date=format-local:%Y%m%d%H%M%S HEAD)
version="$top+git$stamp.$sha"

tmp=$(mktemp)
{
	printf '%s (%s) %s; urgency=medium\n\n' "$(dpkg-parsechangelog -S Source)" "$version" "$(dpkg-parsechangelog -S Distribution)"
	printf '  * Snapshot build of %s.\n\n' "$sha"
	printf ' -- %s  %s\n\n' "$(dpkg-parsechangelog -S Maintainer)" "$(date -R)"
	cat debian/changelog
} > "$tmp"
cat "$tmp" > debian/changelog
rm -f "$tmp"
echo "$version"
