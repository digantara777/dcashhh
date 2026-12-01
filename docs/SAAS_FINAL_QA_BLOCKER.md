# Final QA Blocker

Before merging `copilot/saas-completion`, restore `routes/api.php` from commit `4bdf9bcef081601747ae2cf2661f9791c6d898f2`.

Commit `f27d15f69f836389e1b05ec974befb5ee9852182` replaced the complete API route file with a short route subset, causing existing API endpoints to be missing.

## Required checks

- Restore all existing protected API routes.
- Register SaaS billing webhooks without removing POS webhooks.
- Run `php artisan route:list` and compare the route count against the parent commit.
- Run focused PHPUnit and the full suite.
- Run `vendor/bin/pint`.
