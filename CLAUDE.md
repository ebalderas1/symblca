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

- **Last updated:** 2026-12-13
- **Checked-out branch:** `dev`, in sync with `origin/dev` at `53381b7` (merge of PR #13, `feature/nav-restructure`; confirmed by the user's `git log` output on 2026-12-13). `dev` is the only local branch.
- **Current state:**
  - Merged into `dev`: color palette (PR #1, plan `261122-color-palette`), CLAUDE.md handoff (PR #2), gray-tinted lichen spore header photo (plan `261126-palette-images`), placeholder Lichen Conservation Alliance header logo (`feature/header-logo`): `images/header/logo-tall.png` (174x244) and `logo-wide.png` (174x100, made with PHP GD from `C:\Users\balde\Pictures\Logo_temp.png`).
  - Merged into `dev`: PR #5, mobile home-page overflow fix in `js/react/src/less/theme.less` (commit `9135bcd`; no plan folder). (PR #37 was opened by mistake on the upstream `symbosu` repo, because GitHub defaults a fork's PR base to its parent; it is now closed. When opening a PR, set base repository to `ebalderas1/symblca`.)
    - Details: the carousel's next arrow at `right: -30px` (inside the `max-width: 580px` media query) stuck 10px past a 375px screen; the arrow offsets are now `-20px`, matching the `.container` padding. The home `.slick-prev`/`.slick-next` also get `z-index: 1`: the left arrow comes before `.slick-list` in the DOM, so it painted behind the link cards. `.search-explain` changed from `width: 400px` to `max-width: 400px`. Verified in DevTools at 375px.
  - Merged into `dev` (merge commit `b9703bb`, 2026-12-09): nav tabs PR from `feature/nav-tab-names`. All edits are in `js/react/src/header/main.jsx`. Nav tabs read Initiatives · Rare Lichens · Resources · About · Contribute.
    - **Rare Lichens:** only the visible `title` of key `tools` changed from 'Explore'. Keys are kept because `profile` is looked up by key.
    - **Publications hidden:** the entry has `hidden: true`, and the render loop filters it out (the same loop for desktop and mobile). Delete that line to bring the tab back. The pages stay reachable by URL.
    - The links under Rare Lichens are unchanged (Mapping, Identify Plants, …); they may need rethinking later.
  - Merged into `dev` (2026-12-12): the `docs/handoff-cleanup` PR closed out plan `261126-palette-images`.
  - Merged into `dev` (2026-12-12, PR #8, `aac45ff`): Initiatives PR from `feature/initiatives-page`. No plan folder.
    - **Page:** `pages/initiatives.php`, using the `pages/mission.php` layout. It has a bracketed placeholder intro and four placeholder sections generated by a PHP `foreach` over the `$initiatives` array (ids `initiative-1`…`initiative-4`, usable as `#` anchors). Photo slots are gray Bootstrap `embed-responsive-4by3` boxes; replace each with `<img class="figure-img img-fluid">`.
    - **Direct-link tab:** a `DROPDOWNS` entry can have a top-level `href` (Initiatives does). It still needs `children: []`, because `componentDidMount` loops over every entry's children; without it the header crashes. `componentDidMount` prefixes `clientRoot` to the `href` and sets `currentAncestor` when it matches `currentPage` (PHP's `SCRIPT_NAME`). The render loop returns the new `HeaderLink` component (`li.nav-item > a.nav-link.header-link`) for those entries.
    - **Styles:** in `theme.less`, `.header-link.nav-link` joins the rounded-corner and padding rule (`.dropdown-toggle.nav-link`) and the hover list. This is scoped with its own class because the footer also uses `.nav-link`. In `header.less`, the mobile sizing is on `a.nav-link`, and the `+` is on `&.dropdown-toggle::after` only.
    - **Dropdown-highlight quirk** (why there are no per-section `#anchor` links yet): the current-page check compares pathnames only, so several anchor links to the same page would all highlight at once.
  - Merged into `dev` (2026-12-12, PR #9, `ea4381c`): style rename from `refactor/style-names`. Mixin `.text-drk-grn()` became `.text-strong()`, and class `.text-light-green` became `.text-heading` (names match the `@text-strong` / `@text-heading` variables). The unused `.bg-light-grn()` was deleted. No visual change. Not renamed: `--oregonflora-light-green` in `css/symbiota/customizations.css` (a separate Symbiota stylesheet) and `.drk-grn` in the unused `header.bak.php`.
  - Merged into `dev` (2026-12-12, `f5b70bd`): banner photos from `feature/banner-photos`.
    - **Images:** `images/header/banner-initiatives.jpg`, `banner-about.jpg`, `banner-rare.jpg`, each 2000x400 at 77–107 KB. They were made by `~/make-banners.php` (PHP GD, outside the repo) from the originals in `C:\Users\balde\Pictures\LCA website\`: a 5:1 crop at full width (top y = 680 / 130 / 510), a 35% black overlay, JPG q80. To re-crop, change the y value and rerun with `php -d memory_limit=512M`.
    - **Classes:** `theme.less` `.info-page #titlebackground` has `.title-initiatives`, `.title-about`, and `.title-rare` → `banner-*.jpg`, all `background-position: center`. Initiatives uses `title-initiatives`; Mission, Contact and Partners use `title-about`; Jobs stays on `title-leaf` (`h1leaf.png`).
    - **Rare:** "Rare Plants" (`pages/rare-plant-guide.php`) redirects to `rare/index.php` while `$RPG_FLAG = 1` (`config/symbini.php:171`). So the live banner is `#infographic-dropdown` at `rare.less:53`; the policy page banner is at `rare.less:212`. Both now use `banner-rare.jpg`. Garden's `#infographic-dropdown` comes from `garden.less` and is unchanged.
  - Merged into `dev` (2026-12-13, PR #12, `da8d615`): `chore/cleanup`. No plan folder.
    - Removed `images/home.jpg`, `images/header/h1casrub2.jpg`, `images/header/h1calcox2.jpg` (about 2.7 MB, no references). Kept `h1redberry.png`/`h1blueberry.png`, which `store.php`, `volunteer.php`, `links.php`, `tutorials.php`, `newsletters.jsx` and `whatsnew.jsx` still use, and `h1publications.jpg`.
    - `theme.less`: both `#titlebackground` fallbacks (`.page-header` and `.info-page`) changed from `darkgreen` to `@neutral-mid`. Verified in DevTools on Mission.
    - Afterwards: local branch deleted with `-d`, remote branch deleted, `git fetch --prune` run.
  - Merged into `dev` (2026-12-13, PR #13, `53381b7`): `feature/nav-restructure`. No plan folder. Branch deleted locally and on GitHub; pruned. Nav now reads Initiatives · Rare Lichens · Resources · About · Contribute.
    - **`header/main.jsx`:** Rare Lichens (key `tools`) is a direct link to `/rare/index.php`, not `/pages/rare-plant-guide.php`, because that page redirects there while `$RPG_FLAG = 1` and the highlight check compares against the redirected `SCRIPT_NAME`. Contribute is a direct link to `/pages/donate.php`. Hidden parked entries: `futureTools` (Mapping, Inventories, Taxonomic Tree) and `contributeMore` (Volunteer, Store). Resources: What is a Lichen? · Find a Lichenologist · Managing and Conserving Lichens · External Resources (`links.php`). About: Mission and Vision · Who We Are (`project-participants.php`) · Contact Us.
    - **Removed from the menu only, files kept:** Identify Plants (`checklists/dynamicmap.php`), OSU Herbarium (`collections/search/index.php`), Grow Natives (`garden/index.php`), Tutorials, News and Events. The user said the first three could be deleted, but they're still linked from `home/main.jsx` cards, `identify.jsx`, `inventory/main.jsx`, `taxaUtils.js`, and PHP (`config/symbini.php`, `header.php`, `collections/list.php`, `sitemap.php`, left menus).
    - **`theme.less`:** `white-space: nowrap` added to the `.dropdown-toggle.nav-link, .header-link.nav-link` rule. Direct links don't get Bootstrap's `.dropdown-toggle { white-space: nowrap }`, so "Rare Lichens" wrapped to two lines.
    - **Pages:** `<title>` and `<h1>` renamed in `mission.php` (Mission and Vision), `project-participants.php` (Who We Are), `links.php` (External Resources); `<h2>`s and body content untouched (still OregonFlora text). New placeholder pages `pages/what-is-a-lichen.php`, `find-a-lichenologist.php`, `managing-lichens.php`, using banner `title-about` until a Resources banner exists.
- **In review (2026-12-13): `feature/about-content`** (one commit with this Handoff; pushed and PR opened, unless `git status` says otherwise). No plan folder.
  - **`pages/mission.php`:** the whole OregonFlora body (mission, Scope, History, Project Organization, photos) was replaced with the Alliance's text: `h2` Mission + `p`, `h2` Vision + `p`, "We aim to:" + an `<ol>` of six goals, each lead phrase in `<strong>`. The old text is only in Git history. Its photos in `pages/images/` (`student_looking_at_plant.jpg`, `volunteer4.jpg`, `ofp_atlas_map.jpg`, `history_*.jpg`, `oxa_ore_2338b*.png`, `volunteer1.jpg`) may now be unused.
  - **`pages/project-participants.php`** (Who We Are): new `h2` "The North American Lichen Conservation Alliance" + the user's intro paragraph. The heading also gives the spacing below the banner, since `.info-page` only spaces `h2`s (`margin-top: 2rem`), not a leading `p`. Project Partners, Key Supporters, Students and Affiliates are bracketed placeholders; Advisory Council became **Steering Committee** with 13 real names (written by the user). The unused `obfuscate()`/Rot13 email helper at the top is still there.
  - After merge: `git switch dev`, `git pull` (confirm `Fast-forward`), `git branch -d feature/about-content`, `git push origin --delete feature/about-content`, `git fetch --prune`.
- **Uncommitted:** `includes/donationButton.php` and `includes/minimalheader.php` are untracked; they're mine and stay out of all commits.
- **Start of next session:** ask the user to run `git status --short` and `git --no-pager log --oneline -1` in `~/symblca`. Expect only the two `?? includes/` files, and the merge of the about-content PR with `(HEAD -> dev, origin/dev)`; if not, walk through the after-merge steps above.
- **Learned (2026-12-12):**
  - Before restyling a page, confirm which file actually renders it: check the address bar after clicking, and look for redirects and feature flags such as `$RPG_FLAG`.
  - After `git pull`, read the output: it must say `Fast-forward` (or list files). A silently skipped pull left local `dev` at `cf00dff`; the next feature branch then started from it, and its PR conflicted on `CLAUDE.md`. The fix was `git merge origin/dev` on the branch plus `git checkout --ours CLAUDE.md`.
  - Claude's Handoff edits make `CLAUDE.md` dirty, and that blocks `git switch`, `merge` and `stash pop`. During those sequences, Claude holds off editing `CLAUDE.md` until the user confirms the git step is done, or the user commits the Handoff first.
  - After `git stash pop`, check for `CONFLICT`. On a conflict, the stash is kept and the file gets markers.
- **Learned (2026-12-13):**
  - The push output's `/pull/new/<branch>` link defaults the PR base to upstream `symbosu`; it happened twice (#37, then a closed PR for `chore/cleanup`). Always open PRs from `https://github.com/ebalderas1/symblca/compare/dev...<branch>`, which names the base explicitly.
- **Next up (ideas, not started):**
  - Replace the Initiatives placeholder text and photos with real content; give each initiative its own link when it gets its own page.
  - Write content for the three Resources placeholder pages, and give them their own banner (`title-resources`, made like the 2026-12-12 banners). Rewrite the OregonFlora body text on External Resources (`links.php`). Fill the Who We Are placeholders (Partners, Supporters, Students, Affiliates).
  - `.subhead` never applies: `theme.less:549` nests it inside `h2`, so it compiles to `.info-page h2 .subhead` (a descendant), but pages write `<h2 class="subhead">`. A fix would be `&.subhead` (36px); that would visibly change Initiatives and the three Resources pages, so decide before changing it.
  - Check whether the old Mission photos in `pages/images/` are referenced anywhere else; if not, `git rm` them.
  - Deleting Identify Plants / OSU Herbarium / Grow Natives: first remove or repoint every link listed under `feature/nav-restructure`, then delete as its own branch.
  - Replace the placeholder logo with the final one, ideally with a real wide/small version for the 87x50 slot.
  - After the final logo is in, `git rm` the unused `images/header/oregonflora-logo*.png`.
  - Replace remaining green image assets (magnifier icons, garden view-toggle icons); deferred by choice.
  - Look at `--oregonflora-light-green` in `css/symbiota/customizations.css` (lines 48, 228): a hue-named CSS variable in the Symbiota stylesheet.
- **Open questions:** none.
