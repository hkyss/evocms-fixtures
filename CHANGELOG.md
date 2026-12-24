# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project follows
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.4.0] - 2026-12-24

### Added

- `FIXTURES_PANEL_WRITES=true` (`fixtures.panel.writes`) lets the panel generate and drop on a
  site that does not look like a development one. A published `config/fixtures.php` needs the key
  to read the variable.

### Changed

- The panel's default gate asks for a manager with the `settings` permission; any signed-in
  manager passed before. A callable in `fixtures.panel.gate` works as it did.
- The panel generates and drops only where `app.env`, `APP_ENV` or `app.debug` says development,
  or the site is configured with a local address (`localhost`, `*.localhost`, `*.test`, loopback).

### Fixed

- A chunk the server refuses for any reason is taken back out of the batch record. Only a
  duplicate key did that before, so after a lock timeout or an oversized value the record claimed
  ids that were never written, and `fixture:drop` could later delete content created on them.

## [1.3.0] - 2026-11-19

### Changed

- `fixture:make` stops on a site that does not look like a development one: `app.env` (or `APP_ENV`
  in the process environment) must be `local`, `development`, `dev` or `testing`, or `app.debug`
  must be on. Evolution ships `production` with debug off, so a stock site needs `--force`.
  `--no-interaction` does not count as `--force`.
- The panel is added only to HTML responses (`text/html` or `application/xhtml+xml`) that have a
  closing `</body>`. Feeds, JSON and pages without a body tag are left as they were.

### Fixed

- A batch is recorded before it is written. Each range is noted before its first chunk and
  widened before every chunk, so a batch that dies part-way can still be dropped, and a row
  another process writes while the batch runs is no longer taken by `fixture:drop`. The closure
  and the template variable values are written with ids from a reserved block like every other
  table. Inserts are still multi-row; the speed is the same within a few percent.

## [1.2.6] - 2026-10-29

### Changed

- The comments the code already says are gone from the config, the panel and the plan. Nothing
  that runs has changed.

## [1.2.5] - 2026-09-01

### Changed

- The code is unchanged from 1.2.4. Packagist names for 1.2.4 a commit this repository no longer
  holds: the tag moved after Packagist had read it, and the metadata kept the commit it used to
  point at. GitHub still serves that commit by its sha, so the install unpacks the tree from
  before the move, and it fails outright once GitHub collects the commit. A new tag is a version
  Packagist reads fresh, so `^1.2` resolves to a commit the repository has.

## [1.2.4] - 2026-08-31

### Changed

- The code is unchanged from 1.2.3. GitHub answers 400 to the one address composer downloads a
  package from — `api.github.com/repos/hkyss/evocms-fixtures/zipball/<sha>` — for the commit
  1.2.3 points at, while that same commit comes down by tag, by short sha, through `zip/` and
  as a tarball, and every other commit in the repository zips fine. Nothing here is broken and
  there is nothing to wait for on this side: a new commit is a new address, and an install that
  asks for `^1.0` gets one that serves.

## [1.2.3] - 2026-08-28

### Changed

- The Packagist keyword is `evolution-cms`, the spelling the rest of the family publishes under;
  this package alone said `evolutioncms` and fell out of the neighbouring search results. The
  code is unchanged from 1.2.2.

## [1.2.2] - 2026-08-27

### Changed

- `fixture:make` no longer opens with two lines promising that every row lands above what the
  tables already hold and that the batch is recorded so it can be dropped again. The first is
  what the package is for, and the second is printed as a runnable command once the batch
  exists. What is left is where it writes, what it is about to write, and the question.

## [1.2.1] - 2026-08-27

### Changed

- The panel says less. The form's note repeated the limit the endpoint states when it refuses
  a batch, and promised the writes could be dropped again beside the tab that drops them; the
  benchmark explained itself in a placeholder and called itself read-only under its results.
  All of it is in the README. The ceiling moved into the Documents label, which is read before
  the number is typed rather than after it is refused.

## [1.2.0] - 2026-08-27

### Fixed

- The generated tree was one level deep whatever it was asked for. Containers were taken from
  the front of the range, so they hung off the root and everything else sat directly under
  them; and because a container landed on an exact multiple of the step while the pool was as
  large as the containers opened so far, the arithmetic picking its parent came out zero every
  time, which is the root. Containers are now spread across the range and the parent is picked
  from a sequence that does not share a factor with the step.

### Added

- `--depth` caps the number of levels; zero, the default, lets the tree find its own.

## [1.1.0] - 2026-08-27

### Added

- A panel: a pill on the site that lists batches, generates one, drops one and runs a
  read-only benchmark over the queries Evolution leans on. Off unless `FIXTURES_PANEL=gated`,
  drawn only for a signed-in manager, and every request it makes carries a token derived from
  that session and the site id. `true` is refused — the endpoint writes and deletes rows.
- `Integration\Evolution\FixturesEvolutionServiceProvider`, which carries the panel and the
  console commands both.

## [1.0.0] - 2026-08-27

### Added

- `fixture:make`, which generates a document tree with a closure table that agrees with it,
  templates and template variables, their values, and optionally users, member groups and the
  document groups that gate the content.
- `fixture:list` and `fixture:drop`, which read the record of what was generated and remove
  exactly that — by id range, newest batch first, leaving other batches and pre-existing
  content alone.
