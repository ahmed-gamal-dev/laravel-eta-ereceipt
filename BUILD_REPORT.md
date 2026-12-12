# Build report

Built at `/Users/ahmedgamal/Server/opensource/laravel-eta-ereceipt`. `laravel-eta` exists and was read for conventions, but this package has independent eReceipt DTOs, paths and POS authentication. `laravel-fawry` and `laravel-paypal` were also read for package layout and test conventions.

## File map

| Path | Responsibility |
| --- | --- |
| `composer.json`, `config/eta-ereceipt.php`, `.env.example`, `phpunit.xml` | Package metadata, environment settings, placeholders and Testbench/PHPUnit setup. |
| `src/EtaReceiptServiceProvider.php`, `src/EtaReceiptConfig.php`, `src/EtaReceipt.php`, `src/EtaReceiptClient.php` | Laravel bindings, HTTPS/config validation, aggregate API and typed HTTP operations. |
| `src/Auth/PosTokenProvider.php` | POS client-credentials login, cache and one 401 re-login. |
| `src/Data/` | Receipt v1.2, submission, retrieval, notification and violation DTOs with decimal strings. |
| `src/Serialization/Canonicalizer.php`, `src/Uuid/ReceiptUuid.php` | Canonical JSON text and deterministic content-derived receipt UUID. |
| `src/Signing/` | Small interface, software PEM signer, DER encoder and CAdES-BES CMS builder. |
| `src/Validation/ReceiptValidator.php` | Locally checkable Receipt FAQ rules. |
| `src/Enums/`, `src/Events/`, `src/Exceptions/` | Typed codes, lifecycle events and safe exception classes. |
| `tests/` | Offline HTTP, UUID, canonicalization, CMS, token, API, notification, config and validator tests. |
| `.github/workflows/tests.yml` | PHP 8.2/Laravel 11, PHP 8.3/Laravel 12 and PHP 8.4/Laravel 13 matrix. |

## API facts verified from sources

| Fact | Page and conclusion |
| --- | --- |
| POS authentication | [Authenticate POS](https://sdk.invoicing.eta.gov.eg/ereceiptapi/01-authenticate-pos/) uses `POST https://id.../connect/token`, `grant_type=client_credentials`, the four device headers and B2C/POS activation server conditions. |
| Submission route and response | [Submit Receipt Documents](https://sdk.invoicing.eta.gov.eg/ereceiptapi/02-submit-receipt/) uses `POST /api/v1/receiptsubmissions`, JSON, submission-level signatures and 202 accepted/rejected structures. |
| Retrieval routes | [eReceipt API](https://sdk.invoicing.eta.gov.eg/ereceiptapi/) defines details, raw, search, recent and submission-details operations. |
| Notifications | [Receive Receipt Notifications](https://sdk.invoicing.eta.gov.eg/ereceiptapi/09-receive-receipt-notifications/) uses `PUT /notifications/receipts`, a deliveryId and batched receipt messages; it expects 200. |
| Receipt structure | [Receipt v1.2](https://sdk.invoicing.eta.gov.eg/documents/receipt-v1-2/) and [Types](https://sdk.invoicing.eta.gov.eg/types/) define v1.2 fields and confirm v1.0/v1.1 retirement. |
| UUID and validation | [Receipt Issuance FAQ](https://sdk.invoicing.eta.gov.eg/receiptissuancefaq/) defines the seven UUID steps and core local/server rules. |
| Canonicalization | [Document Serialization Approach](https://sdk.invoicing.eta.gov.eg/document-serialization-approach/) defines culture-invariant uppercase names, exact simple values, array prefixing and whole-batch eReceipt serialization. |
| CAdES-BES | [Signature Creation](https://sdk.invoicing.eta.gov.eg/signature-creation/) defines canonical text, SHA-256 and CAdES-BES signing. |

## Receipts and signing facts

- Confirmed enum codes shipped: sale `s` and professional services sales `SP`. A plain string remains accepted for receipt types not confirmed here.
- `feesAmount` and `adjustment` are required to be zero where supplied.
- P-buyer name and ID are required at or above the v1.2 threshold of `150000 EGP`.
- The UUID FAQ serializes and normalizes the single receipt without explicitly naming the same algorithm as the batch serialization page. This package assumes the Document Serialization Approach algorithm for both; that assumption is recorded rather than hidden.
- The submission page states receipt signature validation will not be deployed until ETA decides to deploy it. This package produces a CMS signature and does not claim ETA validates it.

## Secondary or unconfirmed details

- Live POS credentials, POS activation, taxpayer B2C tag, certificate acceptance and submission workflow window are unconfirmed.
- Search and recent query parameter names and paging values are passed through without inventing a proprietary code table.
- Provider body shapes beyond the documented top-level fields may vary; typed fields are preserved where documented.
- The notification endpoint also documents an `Authorization: ApiKey` header, but the package does not authenticate inbound callbacks. The host must enforce its own route security and confirm status with Get Receipt Details.

## Deliberately left out

- No live submission test or live credential use.
- No database migrations, models, routes, controllers, views, jobs, offline queue or printing.
- No receipt package download, anonymous details, document type lookup or toolkit API.
- No complete tax, tax subtype, unit, activity or payment method code lists.
- No hardware-token or remote-signing implementation; `Signer` is the extension point.

## Validation commands and results

Runtime used for the primary suite: PHP 8.4.22, Laravel 12.77 dependencies in `laravel-paypal`, PHPUnit 11.5.58 and the package-local namespace bootstrap.

- `php /Users/ahmedgamal/Server/opensource/laravel-paypal/vendor/phpunit/phpunit/phpunit --bootstrap tests/bootstrap.php --colors=never` — passed: 18 tests, 51 assertions, 1 live test skipped.
- Composer dependency update/install into the target initially failed on archive extraction/workspace cwd behavior. Retried with `COMPOSER_MAX_PARALLEL_HTTP=1` and `--prefer-dist` but the mounted-workspace extraction issue remained.
- PHPUnit and Testbench dependencies were available from `laravel-paypal`; package source and tests were loaded through `tests/bootstrap.php`. This framework version and available dependency set are recorded rather than fabricated as a matrix run.
- `php '/Users/ahmedgamal/Library/Application Support/Herd/bin/composer' validate --strict --no-interaction` — passed; Composer only warned that the root package version defaults to `1.0.0`.
- `php /Users/ahmedgamal/Server/opensource/laravel-paypal/vendor/bin/pint --test src tests config` — passed.
- `php /Users/ahmedgamal/Server/opensource/laravel-paypal/vendor/phpunit/phpunit/phpunit --bootstrap tests/bootstrap.php --colors=never` — passed: 18 tests, 53 assertions, 1 live test skipped.

## TODOs

- Obtain real POS credentials and activate the POS through the supported ETA channel.
- Confirm the taxpayer has the B2C tag.
- Confirm real certificate/PKCS#1 or PKCS#8 private-key interoperability and submission acceptance.
- Verify live search/filter parameter names and submission-window configuration.

## Untested

- Live ETA login, submission, receipt validation, retrieval or notification delivery.
- ETA signature validation because it is not deployed according to the SDK.
- Hardware/security-module signing.
