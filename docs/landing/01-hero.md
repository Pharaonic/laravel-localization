---
view: components.packages.package-hero
badges:
  - label: Laravel Package
    color: blue
  - label: "{package.latestVersionLabel}"
    color: green
  - label: "{package.license} License"
    color: purple
  - label: "{package.downloadsShort}+ downloads"
    color: blue
  - label: AI Ready · Laravel Boost
    color: violet
eyebrow: "{package.name}"
title: Every language
highlight: at its own URL
buttons:
  - label: View Full Documentation
    href: "{card.docsUrl}"
    style: primary
    icon: arrow-right
  - label: View on GitHub
    href: "{package.githubUrl}"
    style: ghost
    external: true
install: "{card.install}"
labels:
  copy: Copy
  copied: Copied!
---

{package.name} registers your routes once per language as real, cacheable Laravel routes, with translated paths and localized slugs, and negotiates the language of API responses from the user, session, cookie or Accept-Language header, without hidden redirects or shared state. It is AI ready: `php artisan boost:install` teaches your coding agent the whole package through Laravel Boost.
