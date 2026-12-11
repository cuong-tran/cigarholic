#!/usr/bin/env bash
# Rebuilds the translation files of cigarholic-core (ORD-17): the .pot template, the Vietnamese .po merged
# against it, the compiled .mo and the JSON files WordPress loads for block editor scripts.
#
# Usage: scripts/i18n.sh          regenerate everything under web/app/mu-plugins/cigarholic-core/languages/
#        scripts/i18n.sh --check  regenerate into a temp dir and fail when a committed .pot, .mo or JSON file is stale or
#                                 orphaned, or when a translated string is also used by the theme (CI runs this)
#
# Needs GNU gettext (xgettext, msgmerge, msgfmt: `brew install gettext` or `apt install gettext`) and php.
# The .po files are edited by hand; only the strings that staff see in WP admin are translated, customer-facing
# strings stay untranslated on purpose (the site language is en_US and customers always get English).
set -euo pipefail

cd "$(dirname "$0")/.."
plugin=web/app/mu-plugins/cigarholic-core
out="$plugin/languages"
check=0
for tool in xgettext msgmerge msgfmt msgunfmt php; do
  command -v "$tool" > /dev/null || { echo "scripts/i18n.sh needs $tool (GNU gettext: brew install gettext or apt install gettext)" >&2; exit 1; }
done
[[ "${1:-}" == "--check" ]] && check=1
if [[ $check -eq 1 ]]; then
  out="$(mktemp -d)"
  cp "$plugin"/languages/*.po "$out/"
fi
mkdir -p "$out"

tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT

# block.json titles, descriptions and keywords are translated by WordPress through the block's textdomain;
# expose them to xgettext as ordinary calls.
php scripts/i18n-blocks.php "$plugin" > "$tmp/block-json-strings.php"

KEYWORDS=(--keyword=__ --keyword=_e '--keyword=_x:1,2c' '--keyword=_n:1,2' --keyword=esc_html__ --keyword=esc_attr__ --keyword=esc_html_e --keyword=esc_attr_e)
COMMON=(--from-code=UTF-8 --add-comments=translators --no-wrap --sort-by-file --package-name=cigarholic-core --copyright-holder='HuyLinh LLC' --msgid-bugs-address='')
(
  cd "$plugin"
  cp "$tmp/block-json-strings.php" "$tmp/blocks.php"
  { find src templates blocks -name '*.php' | LC_ALL=C sort; echo "$tmp/blocks.php"; } > "$tmp/php-files.txt"
  find blocks -name '*.js' | LC_ALL=C sort > "$tmp/js-files.txt"
  xgettext --language=PHP "${COMMON[@]}" "${KEYWORDS[@]}" --files-from="$tmp/php-files.txt" -o "$tmp/php.pot" 2> "$tmp/xgettext.log" || { cat "$tmp/xgettext.log" >&2; exit 1; }
  xgettext --language=JavaScript "${COMMON[@]}" "${KEYWORDS[@]}" --files-from="$tmp/js-files.txt" -o "$tmp/js.pot" 2>> "$tmp/xgettext.log" || { cat "$tmp/xgettext.log" >&2; exit 1; }
  msgcat --no-wrap --sort-by-file "$tmp/php.pot" "$tmp/js.pot" -o "$tmp/raw.pot"
)
# Drop the volatile header date and the temp path of the generated block.json strings file.
sed -E -e '/^"POT-Creation-Date:/d' -e "s#[^ ]*/blocks\.php:[0-9]+#blocks/block.json#g" \
  -e 's/^# SOME DESCRIPTIVE TITLE\./# Translation template of the cigarholic-core mu-plugin (text domain cigarholic)./' \
  -e '/^# Copyright \(C\) YEAR/d' -e '/^# FIRST AUTHOR/d' -e '/^# This file is distributed/d' \
  -e '/^"PO-Revision-Date:/d' -e '/^"Last-Translator:/d' -e '/^"Language-Team:/d' "$tmp/raw.pot" > "$out/cigarholic.pot"

for po in "$out"/cigarholic-*.po; do
  msgmerge --quiet --update --no-fuzzy-matching --backup=none --no-wrap --sort-by-file "$po" "$out/cigarholic.pot"
  msgfmt --check --statistics -o "${po%.po}.mo" "$po"
  php scripts/i18n-json.php "$po"
done

# No translated string may also be used by the theme (same text domain): see the script.
theme_status=0
php scripts/i18n-check-theme.php "$out" || theme_status=1

if [[ $check -eq 1 ]]; then
  status=$theme_status
  for f in "$out"/*; do
    same=0
    if [[ "$f" == *.mo ]]; then
      # Compiled catalogs differ in layout between gettext versions: compare what they contain.
      diff -q <(msgunfmt "$f" 2> /dev/null) <(msgunfmt "$plugin/languages/$(basename "$f")" 2> /dev/null) > /dev/null && same=1
    elif [[ "$f" == *.pot || "$f" == *.po ]]; then
      # Source references (#: lines) are wrapped differently by different gettext versions: compare everything else.
      diff -q <(grep -v '^#:' "$f") <(grep -v '^#:' "$plugin/languages/$(basename "$f")") > /dev/null 2>&1 && same=1
    else
      diff -q "$f" "$plugin/languages/$(basename "$f")" > /dev/null 2>&1 && same=1
    fi
    [[ $same -eq 1 ]] || {
      echo "stale: languages/$(basename "$f") (run scripts/i18n.sh)" >&2
      [[ "$f" == *.mo ]] || diff -u <(grep -v '^#:' "$plugin/languages/$(basename "$f")") <(grep -v '^#:' "$f") 2>&1 | head -40 >&2 || true
      status=1
    }
  done
  # Committed files that the rebuild no longer produces (for example the JSON of a block that was removed).
  for f in "$plugin"/languages/*; do
    [[ -e "$out/$(basename "$f")" ]] || { echo "stale: languages/$(basename "$f") is no longer generated" >&2; status=1; }
  done
  rm -rf "$out"
  exit $status
fi
exit $theme_status
