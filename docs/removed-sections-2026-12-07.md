# Removed homepage sections — 7 December 2026

Requested by the site owner: remove three homepage sections, keep a backup of
each, and record exactly what disappeared. Nothing was deleted from git
history; this file and the backups are the restore path.

## 1. "Start with your situation" (use-case grid)

- **Where:** `wp-content/themes/compareoxygen/front-page.php`, section wrapped in
  `if (!empty($use_cases) && !is_wp_error($use_cases))`, id none, class
  `section section--white`, grid `.use-case-grid`.
- **Settings keys:** `cases_eyebrow`, `cases_title`, `cases_intro` (still present
  in `inc/site-settings.php`, now unused).
- **Backup:** `docs/removed-sections-backup/start-with-your-situation.php.txt`
- **Also removed:** the `$use_cases` query in `front-page.php`.
- **Still live:** the `poc_use_case` taxonomy, its archive templates, and the
  `/use-case/...` pages. Only the homepage block is gone.

## 2. "Feature glossary" (six feature cells)

- **Where:** `front-page.php`, `section section--white` with
  `coc_opt('features_eyebrow')`, grid `.feature-grid` and six `.feature-cell`
  articles (pulse dose, battery, weight, noise, FAA, warranty).
- **Settings keys:** `features_eyebrow`, `features_title`, `features_intro`.
- **Backup:** `docs/removed-sections-backup/feature-glossary.php.txt`

## 3. "Featured reviews" (review rows)

- **Where:** `front-page.php`, `section` with `coc_opt('reviews_eyebrow')`,
  `.review-list` rendering four `compareoxygen_review_row()` rows.
- **Settings keys:** `reviews_eyebrow`, `reviews_title`.
- **Backup:** `docs/removed-sections-backup/featured-reviews.php.txt`

## How to restore

1. Open the matching `.php.txt` backup.
2. Paste the block back into `front-page.php` at the position it occupied:
   - use-case grid: after the top-picks section, before the awards block;
   - feature glossary: after the "How we compare" steps, before the guides block;
   - featured reviews: after the feature glossary, before the guides block.
3. Restore `$use_cases` if the use-case block is coming back:
   `$use_cases = get_terms(['taxonomy' => 'poc_use_case', 'hide_empty' => true]);`
4. Commit and deploy; no database change is needed, because the settings keys
   were never deleted.

## Related change

"Common questions" was renamed to **"Common questions and FAQ"** by changing the
default of `faq_eyebrow` in `inc/site-settings.php`.
