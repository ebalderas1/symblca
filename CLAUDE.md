# CLAUDE.md

@AGENTS.md

The line above imports the shared codebase index (AGENTS.md). Everything below is specific to how I work with Claude on this project.

## How to work with me: teaching mode

Respond as a professor teaching an undergraduate student.

- Explain the *why* behind each step, not just the *what*. Connect it to concepts I can reuse (e.g. how LESS variables compile to CSS, what a git branch is for).
- Define a term the first time it comes up. Assume I know basic programming but not this codebase or its tools.
- Break work into small, numbered steps I can follow and verify one at a time.
- After a non-obvious step, tell me what I should see if it worked, and what a common mistake looks like.
- When there are multiple ways to do something, recommend one and briefly say why.
- Encourage me to try things myself. If I share an error or output, help me read it before giving the fix.

## Don't run code unless I ask

- Do **not** run commands, scripts, builds, git operations, or tests, and do not edit or create files, unless I specifically ask you to in that message. Permission for one action does not carry over to the next.
- Reading and searching files to understand the code is fine, so your instructions are accurate.
- **Exception: you maintain the active plan's `TASKS.md` and `PLAN.md`.** In `docs/agent-docs/plans/<YYMMDD>-<slug>/`, update both yourself without being asked:
  - `TASKS.md`: check off a task when I say it's done, fix its `Files`/`Do` lines to match what was actually done, and keep the `Status:` line current.
  - `PLAN.md`: keep `Status:`, `Affected Code` and the **Handoff** section (current state, next step, open questions, learned) current as work progresses or decisions change.
  - Tell me in one line what you changed. This covers editing these two files only, not staging or committing them.
- **Exception: you also maintain the Handoff section at the bottom of this file.** Keep it current yourself without being asked (at the start of a session if it's stale, and as work progresses). Edit only that section, never stage or commit it, and tell me in one line what you changed.
- Instead, give me the exact steps and code to run myself:
  - say *where* to run each command (WSL terminal, and which directory),
  - put commands and code in copy-pasteable code blocks,
  - for file changes, show the file path and the exact edit (before/after or a diff),
  - say how to check that it worked.
- Flag anything risky (deleting files, `git reset`, force-push, database changes) before the step, not after.

## Environment

- The repo lives at `~/symblca` inside WSL (Ubuntu). Run git and npm from a **WSL terminal**; Windows Git refuses the `\\wsl.localhost\...` path ("dubious ownership").
- No git pager: in every git command you give me, use `git --no-pager …` (e.g. `git --no-pager diff`), and cap long output (`git --no-pager log --oneline -10`). Git is also set globally to `core.pager cat` (since 2026-12-09), but keep the flag in instructions so they work on any machine.
- Local site: http://localhost/symblca/ (Apache + PHP 8.5 + MariaDB, all inside WSL). The local database has very little data, so many pages show empty results.
- Build JS and CSS: `cd ~/symblca/js/react && npm run build`. Compiled CSS goes to `css/compiled/` (gitignored). Press Ctrl+F5 in the browser to bypass the cache after a rebuild.
- Multi-session work: plans go in `docs/agent-docs/plans/<YYMMDD>-<slug>/`, copied from `docs/agent-docs/plans/_template/`.

## Handoff

Keep this section current (Claude maintains it; see the exception above), so the next session can pick up cold.

- **Last updated:** 2026-12-13 (end of session)
- **Checked-out branch:** `dev`, in sync with `origin/dev` at `34fd9d7` (merge of PR #14). `dev` is the only local branch. At wrap-up, Claude recommended committing this Handoff on `docs/handoff-2026-12-13` with a PR (see "Start of next session").
- **Current state** (all merged into `dev`; no open branches or plans):
  - **Palette and header** (PR #1, plans `261122-color-palette` and `261126-palette-images`, `feature/header-logo`): role-named palette in `js/react/src/less/mixins.less` (`@accent`, `@neutral-mid`, `@text-heading`, `@text-strong`, …); gray-tinted lichen header photo; placeholder logo `images/header/logo-tall.png` (174x244) and `logo-wide.png` (174x100, made with PHP GD from `C:\Users\balde\Pictures\Logo_temp.png`).
  - **Mobile home overflow** (PR #5, `9135bcd`): carousel arrows at `-20px` (matching `.container` padding) with `z-index: 1`; `.search-explain` uses `max-width: 400px`.
  - **Style names** (PR #9): `.text-strong()` and `.text-heading` (formerly `.text-drk-grn()` / `.text-light-green`). Not renamed: `--oregonflora-light-green` in `css/symbiota/customizations.css`, and `.drk-grn` in the unused `header.bak.php`.
  - **Banners** (`f5b70bd`): `images/header/banner-initiatives.jpg`, `banner-about.jpg`, `banner-rare.jpg` (2000x400, 77–107 KB), made by `~/make-banners.php` (PHP GD, outside the repo) from `C:\Users\balde\Pictures\LCA website\`: 5:1 crop (top y = 680 / 130 / 510), 35% black overlay, JPG q80; rerun with `php -d memory_limit=512M`. Classes in `theme.less` `.info-page #titlebackground`: `.title-initiatives`, `.title-about` (Mission, Who We Are, Contact, and the three Resources pages), `.title-rare`. Jobs still uses `title-leaf` (`h1leaf.png`). The live Rare banner is `#infographic-dropdown` in `rare.less:53` (policy page `rare.less:212`).
  - **Cleanup** (PR #12): removed `images/home.jpg`, `h1casrub2.jpg`, `h1calcox2.jpg`; the `#titlebackground` fallbacks are `@neutral-mid`, not `darkgreen`. `h1redberry.png`/`h1blueberry.png` are still used (store, volunteer, links, tutorials, newsletters, whatsnew).
  - **Nav** (`js/react/src/header/main.jsx`; PRs from `feature/nav-tab-names`, #8 and #13). Tabs: Initiatives · Rare Lichens · Resources · About · Contribute.
    - **Direct-link tabs:** Initiatives → `/pages/initiatives.php`, Rare Lichens (key `tools`) → `/rare/index.php`, Contribute → `/pages/donate.php`. A `DROPDOWNS` entry with a top-level `href` renders as `HeaderLink` (`a.nav-link.header-link`). It still needs `children: []`, because `componentDidMount` loops over every entry's children; without it the header crashes. Rare Lichens skips `/pages/rare-plant-guide.php` because that redirects to `rare/index.php` while `$RPG_FLAG = 1` (`config/symbini.php:171`), and the highlight compares against the redirected `SCRIPT_NAME`.
    - **Dropdowns:** Resources = What is a Lichen? (`pages/what-is-a-lichen.php`) · Find a Lichenologist (`find-a-lichenologist.php`) · Managing and Conserving Lichens (`managing-lichens.php`) · External Resources (`links.php`). About = Mission and Vision (`mission.php`) · Who We Are (`project-participants.php`) · Contact Us (`contact.php`).
    - **Hidden entries** (`hidden: true`; delete that line to show the tab): `publications`, `futureTools` (Mapping, Inventories, Taxonomic Tree), `contributeMore` (Volunteer, Store).
    - **Out of the menu, files kept:** Identify Plants (`checklists/dynamicmap.php`), OSU Herbarium (`collections/search/index.php`), Grow Natives (`garden/index.php`), Tutorials, News and Events. The user OK'd deleting the first three, but they're still linked from `home/main.jsx` cards, `identify.jsx`, `inventory/main.jsx`, `taxaUtils.js`, and PHP (`config/symbini.php`, `header.php`, `collections/list.php`, `sitemap.php`, left menus).
    - **Styles:** in `theme.less`, `.header-link.nav-link` shares the `.dropdown-toggle.nav-link` rule (rounded corners, padding, `white-space: nowrap`; direct links don't get Bootstrap's `.dropdown-toggle` nowrap) and the hover list. In `header.less`, the mobile sizing is on `a.nav-link`, and the `+` is on `&.dropdown-toggle::after` only.
    - **Highlight quirk:** the current-page check compares pathnames only, so several `#anchor` links to one page would all highlight. That's why Initiatives has no per-section links.
  - **Pages:**
    - `initiatives.php`: placeholder intro and four sections from a PHP `$initiatives` array (ids `initiative-1`…`4`); gray 4:3 photo boxes.
    - The three Resources pages: bracketed placeholders.
    - `mission.php` (PR #14): the Alliance's Mission, Vision and six goals (`<ol>`, lead phrases in `<strong>`). All the OregonFlora text is gone, so it's only in Git history.
    - `project-participants.php` (PR #14): `h2` "The North American Lichen Conservation Alliance" + intro; Steering Committee (13 names, from the user); Partners/Supporters/Students/Affiliates are placeholders. The unused `obfuscate()` Rot13 email helper is still there.
    - `links.php`: retitled External Resources; its body is still OregonFlora links.
- **Uncommitted:** `includes/donationButton.php` and `includes/minimalheader.php` are untracked; they're mine and stay out of all commits.
- **Start of next session:**
  1. Ask the user to run `git status --short` and `git --no-pager log --oneline -1` in `~/symblca`. Expected, if the Handoff PR was merged and pulled: only the two `?? includes/` files, and a "Merge pull request … docs/handoff-2026-12-13" line with `(HEAD -> dev, origin/dev)`. If `M CLAUDE.md` still shows, the Handoff wasn't committed; fold it into the next branch with `git switch -c`.
  2. Let the user pick from "Next up". Quick wins: the `.subhead` decision, or the unused Mission photos.
- **Learned:**
  - Before restyling a page, confirm which file actually renders it: check the address bar after clicking, and look for redirects and feature flags such as `$RPG_FLAG`.
  - After `git pull`, read the output: it must say `Fast-forward`. A silently skipped pull once left `dev` behind, and the next branch's PR conflicted on `CLAUDE.md` (fixed with `git merge origin/dev` + `git checkout --ours CLAUDE.md`).
  - Claude's Handoff edits make `CLAUDE.md` dirty, which blocks `git switch` (to an existing branch), `merge` and `stash pop`. During those, Claude holds off editing `CLAUDE.md` until the user confirms the git step is done. `git switch -c` carries the edit along fine.
  - After `git stash pop`, check for `CONFLICT`: the stash is kept and the file gets markers.
  - The push output's `/pull/new/<branch>` link defaults the PR base to upstream `symbosu` (it happened twice: #37 and a closed `chore/cleanup` PR). Always open PRs from `https://github.com/ebalderas1/symblca/compare/dev...<branch>`.
  - `git branch -d` on a pushed branch checks against its upstream (`origin/<branch>`), not `dev`, so it can succeed even if `dev` lacks the merge. The proof is `git log` showing the merge with `HEAD -> dev, origin/dev`.
  - After a pull, rebuild (`npm run build`) if the merge touched JS/LESS: compiled files are gitignored.
- **Next up (ideas, not started):**
  - Content: the Initiatives text and photos (give each initiative its own page and link when ready); the three Resources pages plus a `title-resources` banner (made like the other banners); the Who We Are placeholders; and the OregonFlora links on External Resources.
  - `.subhead` never applies: `theme.less:549` nests it inside `h2`, so it compiles to `.info-page h2 .subhead`, but pages write `<h2 class="subhead">`. A fix would be `&.subhead` (36px); that would visibly change Initiatives and the Resources pages, so decide first.
  - Old Mission photos in `pages/images/` (`student_looking_at_plant.jpg`, `volunteer4.jpg`, `volunteer1.jpg`, `ofp_atlas_map.jpg`, `history_*.jpg`, `oxa_ore_2338b*.png`) may be unused: search for references, then `git rm`.
  - Deleting Identify Plants / OSU Herbarium / Grow Natives: first remove or repoint every link listed under Nav, then delete on its own branch.
  - Final logo (ideally with a real wide/small version for the 87x50 slot), then `git rm` the unused `images/header/oregonflora-logo*.png`.
  - Rename `--oregonflora-light-green` (`css/symbiota/customizations.css` lines 48, 228) to a role-based name.
  - Remaining green image assets (magnifier icons, garden view-toggle icons); deferred by choice.
- **Open questions:** none.
