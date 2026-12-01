# Mediology Client Portal

An early-stage open-source WordPress plugin for private client project dashboards.

## Current features
- Administrator-only project management and client assignment.
- Logged-in clients see published projects assigned to their own WordPress user ID.
- Uses existing WordPress authentication; no external service or API keys required.

## Installation
Copy the plugin folder into `wp-content/plugins/`, activate it, and add `[mediology_client_portal]` to a page. Exclude that page from all page/CDN caching. In Client Projects, create a project, enter the intended client's WordPress user ID and publish it. Test with two different non-admin accounts before using real client information.

## Status
Version 0.1.0 is an experimental starter, not production-ready. PHP syntax checked; WordPress integration and security testing are still required. Proposals, invoicing, payments and file sharing are not implemented.

## Privacy
Never commit credentials, private records or production database exports. Use fictional test data.

## License
MIT.
