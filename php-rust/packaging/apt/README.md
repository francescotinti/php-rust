# apt repository

The lane `.github/workflows/debian-packages.yml` builds the Debian packages
(`phpr-cli`, `phpr-server`), turns them into an apt repository with
`build-apt-repo.sh` and installs them from it in a clean Debian trixie
container, with the signature enforced. The flow follows the one Bernd Zeimetz
uses in [dayz-server-operator](https://github.com/bzed/dayz-server-operator):
a GPG key in the repository secrets, packages built and signed in CI, the
repository published on GitHub Pages.

| What runs the lane | Version | Key | Result |
|---|---|---|---|
| a push to `debian-packaging` or `main` | snapshot, `<changelog version>+git<commit time, UTC>.<sha>` | throwaway, made in the run | rehearsal: built, installed from, never published |
| a release tag `v<changelog version>` on `main`, after the setup below | the one of `debian/changelog` | archive key (secret) | GitHub release created, repository published under `/apt/` on GitHub Pages, then installed from there |

**Only a release tag publishes.** A push to `main` never reaches the people who
installed phpr.

**Every released version stays in the repository.** GitHub Pages replaces the
whole site at each deploy, so the durable store is the GitHub releases: each
release carries its `.deb` files, and the repository is rebuilt from all of
them at every publish (`build-apt-repo.sh` indexes every `.deb` it is given).
`apt install phpr-cli` takes the latest; an earlier one is
`apt install phpr-cli=0.1.0 phpr-server=0.1.0`, and `apt list -a phpr-cli`
lists what is there. A published version never changes its bytes: a re-run of
a tag reuses the packages of its release instead of the ones it just built.
Deleting a GitHub release removes its version from the repository at the next
publish. (The lane reads the first 100 releases.)

## Making a release

1. On `main`: a new entry on top of `php-rust/debian/changelog` (`dch -v 0.2.0`),
   unless the top entry has never been released (`0.1.0` today).
2. Tag that commit with the same version and push the tag:

   ```sh
   git tag -a v0.1.0 -m 'phpr 0.1.0' <commit on main>
   git push origin v0.1.0
   ```

The lane refuses a tag that does not name the changelog version or whose
commit is not on `main`.

## Installing (once the repository is published)

```sh
install -d -m 0755 /etc/apt/keyrings
curl -fsSLo /etc/apt/keyrings/phpr-archive-keyring.asc \
    https://francescotinti.github.io/php-rust/apt/phpr-archive-keyring.asc
cat >/etc/apt/sources.list.d/phpr.sources <<'EOF'
Types: deb
URIs: https://francescotinti.github.io/php-rust/apt
Suites: stable
Components: main
Architectures: amd64
Signed-By: /etc/apt/keyrings/phpr-archive-keyring.asc
EOF
apt update
apt install phpr-cli phpr-server
```

## One-time setup by the maintainer

Nothing is published until all of it is done.

1. The archive key, made in a throwaway keyring. Its private half goes only
   into the repository secret, its public half is committed here:

   ```sh
   export GNUPGHOME=$(mktemp -d)
   gpg --batch --pinentry-mode loopback --passphrase '' \
       --quick-generate-key 'phpr archive signing key' ed25519 sign 2y
   gpg --armor --export > php-rust/packaging/apt/phpr-archive-keyring.asc
   gpg --armor --export-secret-keys | gh secret set APT_GPG_PRIVATE_KEY
   gpgconf --kill all; rm -rf "$GNUPGHOME"; unset GNUPGHOME
   ```

   The lane refuses to sign when the secret is not the committed key.

2. GitHub Pages with the source "GitHub Actions" (Settings > Pages), or:

   ```sh
   gh api -X POST repos/francescotinti/php-rust/pages -f build_type=workflow
   ```

3. Release tags allowed to deploy to the `github-pages` environment (by
   default only the default branch may; Settings > Environments, or):

   ```sh
   gh api -X POST repos/francescotinti/php-rust/environments/github-pages/deployment-branch-policies \
       -f name='v*' -f type=tag
   ```

4. Commit the public key on `main`. The first release tag after that
   publishes.

Renewing the key before it expires: `gpg --quick-set-expire` on an import of
the secret, then both halves again as in step 1 (the fingerprint, and so every
installed `Signed-By`, stays valid).

## Local use

```sh
export GNUPGHOME=$(mktemp -d)      # never your own keyring
gpg --batch --pinentry-mode loopback --passphrase '' --quick-generate-key 'test' ed25519 sign 1d
sh packaging/apt/build-apt-repo.sh <directory with the .deb files> /tmp/phpr-apt
```
