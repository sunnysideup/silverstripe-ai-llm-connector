# Changelog

## [Unreleased] — from start to bcdefad (2026-11-29)

### Added
- Initial release of the AI / LLM Connector module: a thin, provider-independent layer for asking questions to Large Language Models from Silverstripe code.
- Connectors for OpenAI, Claude (Anthropic) and Gemini, plus a harmless `TestConnector` that never calls an API and is used as the fallback in development. Any subclass of the base connector is discovered automatically, so custom connectors can be added easily.
- Provider SDKs are optional. If one is missing, the connector throws a clear error with the exact `composer require` command instead of a fatal PHP error.
- One-line helpers: `ConnectorBaseClass::ask()`, `inst()`, `askQuestionAsJson()` (strips markdown code fences and throws if the answer is not valid JSON), `is_configured()` (never throws) and `get_problem()` (human-readable reason).
- Layered configuration for client, model and API key: environment variables (`SS_LLM_CLIENT_NAME`, `SS_LLM_CLIENT_MODEL[_NAME]`, `SS_LLM_CLIENT_API_KEY[_NAME]`) override YML config, which overrides CMS settings, which override defaults. Temperature, timeout and max tokens are configurable.
- OpenAI requests retry up to 3 times with exponential backoff on timeouts or client errors.
- A new **LLM** tab in the CMS Settings (SiteConfig) for choosing the LLM, model and API key. Fields overruled by environment or YML config are shown read-only with an explanation. The saved key is never displayed again; leaving it blank keeps the existing key.
- A "Test LLM" build task (`dev/tasks/acm-test-llm`) to check the connection. In the browser it requires a POST with a valid security token, since calls cost money; it also works from the command line. Custom questions are limited to 2000 characters, and output is escaped.
- Developer documentation, README, contributing guide, licence, and standard Silverstripe module tooling (CI workflows, issue/PR templates, phpcs, phpstan, phpunit configs, build scripts).

### Changed
- Classes moved from the `Sunnysideup\AutomatedContentManagement` namespace to `Sunnysideup\AiLlmConnector` (see the migration table in `docs/en/INDEX.md`). Environment variables, SiteConfig fields and the task segment are unchanged.

### Fixed
- Several rounds of cleanup to the connectors and the test connector after the initial build (commits only labelled "cleanup"; no specific bug behaviour is visible in the diff).

### Dependencies
- Requires `silverstripe/framework` ^5.0 and `silverstripe/admin` ^2.0 (the framework and admin requirements were downgraded in the history to stay on Silverstripe 5).
- Optional (suggested, not required): `openai-php/client`, `mozex/anthropic-php`, `google-gemini-php/client`.
- No composer delta file was supplied, so no version changes are listed.

### ⚠️ Review carefully
- **Database change:** adds `LLMClient`, `LLMModel` and `LLMKey` columns to `SiteConfig`. Run `dev/build?flush=1` on deploy.
- **Secrets / security:** the API key can be stored in plain text in the database (`Text` field). Prefer environment variables. Masked display shows the last four characters of the key.
- **Configuration:** new environment variables and YML keys (listed above). Existing projects migrating from `automated-content-management` must update namespaces in code and YML config.
- **Cost / external calls:** the module sends user-supplied text to third-party AI providers. The test task is guarded by a security token, but is still reachable in the browser.
- **Known quirk:** `ClaudeConnector` ignores the configured temperature and max tokens (hardcoded to 0.7 and 1000), and the Gemini connector ignores them too.
- `minimum-stability` is set to `dev` in `composer.json`.
- The CI workflows contain schedules that only run for the `silverstripe` GitHub owner.
