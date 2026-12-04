# WPU Draft Parent Pages

[![PHP workflow](https://github.com/WordPressUtilities/wpu_draft_parent_pages/actions/workflows/php.yml/badge.svg 'PHP workflow')](https://github.com/WordPressUtilities/wpu_draft_parent_pages/actions)

Allow draft pages as parent pages.

Features :
---

- Draft pages are available in the "Parent" dropdown (page attributes & quick edit).
- A page can't be published or scheduled while its parent is a draft : it stays a draft.
- Admin notice on a page blocked by its draft parent.
- Admin notice on a draft page with published subpages (their URLs are broken until the parent is published).
