#!/bin/sh
# Builds the signed apt repository from the .deb files in a directory.
#
#   sh packaging/apt/build-apt-repo.sh <deb-dir> <out-dir>
#
# The repository is rebuilt from scratch: <out-dir> is replaced. Every
# .deb in <deb-dir> is indexed, so several versions of a package live side
# by side (apt-ftparchive; the reprepro of Debian trixie keeps one version
# per package). It is signed with the only secret key in GNUPGHOME (CI
# imports the archive key into a temporary home; locally point GNUPGHOME at
# a throwaway directory, never at your own keyring). Needs apt-ftparchive
# (apt-utils), gpg and dpkg-deb.
set -eu

[ $# -eq 2 ] || { echo "usage: $0 <deb-dir> <out-dir>" >&2; exit 2; }
debs=$1
out=$2
here=$(cd "$(dirname "$0")" && pwd)
suite=stable
codename=trixie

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
	[ "$(dpkg-deb -f "$deb" Architecture)" = amd64 ] ||
		{ echo "$deb: not an amd64 package" >&2; exit 2; }
done

rm -rf "$out"
mkdir -p "$out/pool/main/p/phpr" "$out/dists/$suite/main/binary-amd64"
cp "$debs"/*.deb "$out/pool/main/p/phpr/"

cd "$out"
apt-ftparchive packages pool > "dists/$suite/main/binary-amd64/Packages"
gzip -9nk "dists/$suite/main/binary-amd64/Packages"
release=$(mktemp)
trap 'rm -f "$release"' EXIT
apt-ftparchive \
	-o APT::FTPArchive::Release::Origin=phpr \
	-o APT::FTPArchive::Release::Label=phpr \
	-o APT::FTPArchive::Release::Suite="$suite" \
	-o APT::FTPArchive::Release::Codename="$codename" \
	-o APT::FTPArchive::Release::Architectures=amd64 \
	-o APT::FTPArchive::Release::Components=main \
	-o APT::FTPArchive::Release::Description='phpr, a reimplementation of PHP 8.5 in Rust (released versions)' \
	release "dists/$suite" > "$release"
cp "$release" "dists/$suite/Release"
chmod 0644 "dists/$suite/Release"
gpg --batch --yes --clearsign --output "dists/$suite/InRelease" "dists/$suite/Release"
gpg --batch --yes --armor --detach-sign --output "dists/$suite/Release.gpg" "dists/$suite/Release"
# The same tree under the codename, so a sources entry can name either
# (real files: a static host and the artifact store have no symlinks).
cp -r "dists/$suite" "dists/$codename"

# the public key, for Signed-By
gpg --batch --armor --export > phpr-archive-keyring.asc
