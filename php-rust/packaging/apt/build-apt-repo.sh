#!/bin/sh
# Builds the signed apt repository (reprepro) from the .deb files in a
# directory.
#
#   sh packaging/apt/build-apt-repo.sh <deb-dir> <out-dir>
#
# The repository is rebuilt from scratch: <out-dir> is replaced. It is
# signed with the only secret key in GNUPGHOME (CI imports the archive key
# into a temporary home; locally point GNUPGHOME at a throwaway directory,
# never at your own keyring). Needs reprepro, gpg and dpkg-deb.
set -eu

[ $# -eq 2 ] || { echo "usage: $0 <deb-dir> <out-dir>" >&2; exit 2; }
debs=$1
out=$2
here=$(cd "$(dirname "$0")" && pwd)

[ -n "${GNUPGHOME:-}" ] || { echo "GNUPGHOME must point at a keyring with the signing key" >&2; exit 2; }
keys=$(gpg --batch --list-secret-keys --with-colons | grep -c '^sec' || true)
[ "$keys" -eq 1 ] || { echo "$GNUPGHOME must hold exactly one secret key (found $keys)" >&2; exit 2; }

# Only the binary packages this source builds (debian/control) are signed.
built=$(awk '/^Package:/ { print $2 }' "$here/../../debian/control")
ls "$debs"/*.deb > /dev/null
for deb in "$debs"/*.deb; do
	pkg=$(dpkg-deb -f "$deb" Package)
	printf '%s\n' "$built" | grep -qx "$pkg" ||
		{ echo "$deb: package '$pkg' is not built by this source" >&2; exit 2; }
done

rm -rf "$out"
mkdir -p "$out"
out=$(cd "$out" && pwd)
base=$(mktemp -d)
trap 'rm -rf "$base"' EXIT
mkdir "$base/conf"
cp "$here/distributions" "$base/conf/distributions"

codename=$(awk '/^Codename:/ { print $2 }' "$base/conf/distributions")
for deb in "$debs"/*.deb; do
	reprepro --silent --basedir "$base" --outdir "$out" includedeb "$codename" "$deb"
done
# dists/<suite> next to dists/<codename>, so a sources entry can name the
# suite and keep working when the codename changes. reprepro makes it a
# symlink; a static host and the artifact store want real files.
reprepro --silent --basedir "$base" --outdir "$out" createsymlinks
for link in "$out"/dists/*; do
	[ -L "$link" ] || continue
	target=$(readlink -f "$link")
	rm "$link"
	cp -r "$target" "$link"
done
# only the published tree: no database, no configuration
rm -rf "$out/db" "$out/conf"

# the public key, for Signed-By
gpg --batch --armor --export > "$out/phpr-archive-keyring.asc"
