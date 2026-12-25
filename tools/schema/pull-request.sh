#!/usr/bin/env bash
#
# Opens a pull request that updates src/Schema to the newest state of the specification, or updates the open one.
#
# The pull request always holds everything that is not on main yet. As long as only this script commits to its branch,
# the branch is built again from main; commits of somebody else are kept, and main is merged into the branch instead.
#
# Needs a clean checkout with the complete history, installed dependencies and the GitHub CLI.

set -euo pipefail

cd "$(dirname "$0")/../.."

branch=schema-update
bot_name='github-actions[bot]'
bot_email='41898282+github-actions[bot]@users.noreply.github.com'
export GIT_AUTHOR_NAME=$bot_name GIT_AUTHOR_EMAIL=$bot_email GIT_COMMITTER_NAME=$bot_name GIT_COMMITTER_EMAIL=$bot_email

temp=$(mktemp -d)
trap 'rm -rf "$temp"' EXIT

git fetch --quiet origin main
known=$(git ls-remote --heads origin "$branch" | cut -f1)
if [ -n "$known" ]; then
    git fetch --quiet origin "$branch"
fi

# Author and committer, as an amended commit keeps its author, and merge commits, as they can hold changes, too.
others=
if [ -n "$known" ]; then
    others=$(git log --format='%ae%n%ce' "origin/main..$known" | sort -u | { grep -Fxv "$bot_email" || true; })
fi

if [ -n "$others" ]; then
    echo "The branch has commits of somebody else, main is merged into it."
    git checkout --quiet -B "$branch" "$known"
    if ! git merge --quiet --no-edit origin/main; then
        # the schemas are fetched again anyway, everything else needs somebody to look at it
        git checkout --quiet --theirs -- tools/schema/spec
        git add tools/schema/spec
        git commit --quiet --no-edit
    fi
else
    git checkout --quiet -B "$branch" origin/main
fi

# Without the schemas there is nothing to say, so this has to fail. Classes that cannot be generated are a result.
tools/schema/update.sh --fetch

generated=yes
vendor/bin/json2php generate tools/schema/spec -c tools/schema/config.php -o src/Schema > "$temp/update.log" 2>&1 || generated=no
cat "$temp/update.log"

git add -A tools/schema/spec src/Schema
git diff --cached --quiet || git commit --quiet -m '[Schema] Update to the newest state of the specification'

# Pull requests of forks can have a branch of the same name.
find_pull_request() {
    gh pr list --head "$branch" --base main --state "$1" --json number,isCrossRepository --jq '[.[] | select(.isCrossRepository | not)][0].number // empty'
}
number=$(find_pull_request open)

if git diff --quiet origin/main HEAD -- tools/schema/spec ':!tools/schema/spec/COMMIT'; then
    echo "main is up to date with the specification."
    if [ -n "$number" ] && [ -z "$others" ]; then
        gh pr close "$number" --delete-branch --comment 'The specification does not differ from `main` anymore.'
    fi
    exit 0
fi

if [ -n "$known" ] && git diff --quiet "$known" HEAD -- . ':!tools/schema/spec/COMMIT'; then
    if [ -n "$number" ]; then
        echo "The pull request is up to date."
        exit 0
    fi
    if [ -n "$(find_pull_request closed)" ]; then
        echo "The pull request was closed, and nothing changed since."
        exit 0
    fi
fi

mkdir "$temp/main"
# not with "git archive", which leaves out what .gitattributes excludes from releases
GIT_INDEX_FILE="$temp/index" git --work-tree="$temp/main" checkout --quiet origin/main -- tools/schema/spec

run() {
    if "$@" > "$temp/check.log" 2>&1; then
        echo "passed"
    else
        cat "$temp/check.log" >&2
        echo "**failed**"
    fi
}

code_block() {
    printf '```\n%s\n```\n' "$(tail -n 30 "$1" | tr -d '`')"
}

changed_revisions() {
    git diff --name-only origin/main HEAD -- 'tools/schema/spec/*.json' ':!tools/schema/spec/examples' | while read -r file; do
        revision=$(basename "$file" .json)
        if [ "$revision" = draft ]; then echo "\`draft\` (unreleased)"; else echo "\`$revision\` (released)"; fi
    done | paste -sd, | sed 's/,/, /g'
}

commit=$(cat tools/schema/spec/COMMIT)
{
    echo "Changed protocol revisions: $(changed_revisions)"
    echo
    echo "The schema of the specification changed. This pull request holds everything that is not on \`main\` yet, up to [\`${commit:0:8}\`](https://github.com/modelcontextprotocol/modelcontextprotocol/tree/$commit/schema)."
    echo
    if [ "$generated" = no ]; then
        echo "**The classes could not be generated**, so only the schema is updated. Most likely \`tools/schema/config.php\` needs an entry:"
        echo
        code_block "$temp/update.log"
    elif vendor/bin/json2php diff "$temp/main/tools/schema/spec" tools/schema/spec -c tools/schema/config.php > "$temp/report.md" 2> "$temp/diff.log"; then
        head -n 400 "$temp/report.md"
        echo
        if [ "$(wc -l < "$temp/report.md")" -gt 400 ]; then
            echo "The list is cut here. Run \`json2php diff\` to see all of it."
            echo
        fi
    else
        echo "The list of changes could not be created:"
        echo
        cat "$temp/report.md" >> "$temp/diff.log"
        code_block "$temp/diff.log"
    fi
    echo "### Checks"
    echo
    echo "* Generated code is up to date: $(run vendor/bin/json2php generate tools/schema/spec -c tools/schema/config.php -o src/Schema --check)"
    echo "* Unit tests: $(run vendor/bin/phpunit --testsuite=unit)"
    echo "* Integration tests: $(run vendor/bin/phpunit --testsuite=integration)"
    echo "* Code style: $(run vendor/bin/php-cs-fixer fix --dry-run)"
    echo "* Package boundaries: $(run vendor/bin/deptrac analyse --no-progress)"
    echo "* PHPStan: $(run vendor/bin/phpstan analyse --no-progress)"
    echo
    echo "GitHub does not start the pipeline for pull requests of a workflow. Close and reopen this one, or push a commit to its branch, to run it."
    echo
    echo "Classes and properties that only \`draft\` has are tagged \`@experimental\`. What released revisions have keeps its type until the revision is released, so a change of it in \`draft\` is only listed above. New enum cases have no tag. Commits you push to this branch are kept."
    if [ -n "${RUN_URL:-}" ]; then
        echo
        echo "Details of the checks are in the [workflow run]($RUN_URL)."
    fi
} > "$temp/body.md"

git push --quiet --force-with-lease="$branch:$known" origin "$branch"

if [ -n "$number" ]; then
    gh pr edit "$number" --body-file "$temp/body.md"
else
    gh pr create --head "$branch" --base main --title '[Schema] Update to the newest state of the specification' --body-file "$temp/body.md"
fi
