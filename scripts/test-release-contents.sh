#!/usr/bin/env bash
set -euo pipefail

repository_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
test_root="$(mktemp -d)"
source_root="$test_root/source"
staging_root="$test_root/staging"

cleanup_test_root() {
	find "$test_root" -depth -delete
}
trap cleanup_test_root EXIT

mkdir -p \
	"$source_root/includes" \
	"$source_root/__MACOSX" \
	"$source_root/node_modules/package" \
	"$source_root/.git" \
	"$source_root/.wordpress-org" \
	"$source_root/docs" \
	"$source_root/tests" \
	"$staging_root"

touch \
	"$source_root/plugin.php" \
	"$source_root/.DS_Store" \
	"$source_root/includes/.DS_Store" \
	"$source_root/includes/._class-omppm-admin.php" \
	"$source_root/__MACOSX/metadata" \
	"$source_root/node_modules/package/index.js" \
	"$source_root/.git/config" \
	"$source_root/.wordpress-org/banner-772x250.png" \
	"$source_root/docs/development.md" \
	"$source_root/tests/test-plugin.php" \
	"$source_root/Thumbs.db" \
	"$source_root/.env" \
	"$source_root/debug.log" \
	"$source_root/archive.zip"

rsync -a --exclude-from="$repository_root/.distignore" "$source_root/" "$staging_root/"

[[ -f "$staging_root/plugin.php" ]] || {
	printf 'Expected distribution file was excluded.\n' >&2
	exit 1
}

"$repository_root/scripts/audit-release-contents.sh" "$staging_root" >/dev/null

# Prove the second guard fails independently if a forbidden file reaches staging.
touch "$staging_root/.DS_Store"
if "$repository_root/scripts/audit-release-contents.sh" "$staging_root" >/dev/null 2>&1; then
	printf 'Release audit accepted a synthetic .DS_Store file.\n' >&2
	exit 1
fi

printf 'Release exclusion and audit regressions passed.\n'

# A stale changelog used to pass even when the version contract claimed otherwise.
mkdir -p "$test_root/version/scripts" "$test_root/version/includes"
cp "$repository_root/scripts/check-version.php" "$test_root/version/scripts/"
cp "$repository_root/includes/class-omppm-admin.php" "$test_root/version/includes/"
cp "$repository_root"/{README.md,readme.txt,CHANGELOG.md,omppm-override-phpmail-mailpoet.php} "$test_root/version/"
php "$test_root/version/scripts/check-version.php" >/dev/null
for file in readme.txt README.md CHANGELOG.md; do
    sed -E 's/^(= |###? )[0-9]+\.[0-9]+\.[0-9]+/\10.0.0/' "$repository_root/$file" > "$test_root/version/$file"
    if php "$test_root/version/scripts/check-version.php" > "$test_root/result" 2>&1 || ! grep -q 'Version mismatch' "$test_root/result"; then
        printf 'Expected a version mismatch for %s history.\n' "$file" >&2
        exit 1
    fi
    cp "$repository_root/$file" "$test_root/version/"
done
printf 'PASS: All three changelog version mismatches rejected.\n'

# A downloaded pair must verify with no access to the build directory.
cp "$repository_root"/scripts/{build-release,audit-release-contents}.sh "$test_root/version/scripts/"
cp "$repository_root/.distignore" "$test_root/version/"
"$test_root/version/scripts/build-release.sh" >/dev/null
mv "$test_root/version/dist" "$test_root/download"
( cd "$test_root/download" && shasum -a 256 -c ./*.zip.sha256 )
