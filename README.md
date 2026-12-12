# حزمة laravel-eta-ereceipt

## ما الحزمة؟

حزمة Laravel مفتوحة المصدر لبناء إيصالات مصرية وفق Receipt v1.2، وتوليد UUID للسلسلة، وتسلسل دفعة الإيصالات، وإنشاء توقيع CAdES-BES، وإرسال الدفعات إلى واجهات مصلحة الضرائب المصرية.

## المتطلبات

- PHP 8.2 أو أحدث
- Laravel 11 أو 12 أو 13
- امتدادات `bcmath` و`json` و`openssl`

## التثبيت

```bash
composer require ahmedgamal/laravel-eta-ereceipt
```

## نشر الإعداد

```bash
php artisan vendor:publish --tag=eta-ereceipt-config
```

## متغيرات البيئة

راجع `.env.example`. المتغيرات تبدأ بـ `ETA_ERECEIPT_`.

## مثال كامل

```php
use AhmedGamal\EtaReceipt\Data\{BranchAddress,Buyer,DocumentType,Header,ItemData,Receipt,Seller,TaxableItem,TaxTotal};
use AhmedGamal\EtaReceipt\Uuid\ReceiptUuid;

$receipt = new Receipt(
 new Header(now()->utc()->format('Y-m-d\TH:i:s\Z'), 'R-001'),
 new DocumentType('s', '1.2'),
 new Seller('113317713','اسم التاجر','1',new BranchAddress('EG','Cairo','Nasr City','Street','1'),'POS-001',null,'4620'),
 new Buyer('P'),
 [new ItemData('1','Tea','EGS','10001774','EA','1','10.00','10.00','10.00','11.40',[],[], '0','0','0',[new TaxableItem('V001','1.40','V001','14')])],
 '10.00','0','0',[], '10.00','0','11.40',[new TaxTotal('V001','1.40')],'C','0',
);
$receipt = app(ReceiptUuid::class)->chain($receipt, '');
$signed = app(\AhmedGamal\EtaReceipt\EtaReceipt::class)->signBatch([$receipt]);
$result = app(\AhmedGamal\EtaReceipt\EtaReceipt::class)->submit([$receipt]);
```

لا تستعمل القيم الوهمية لإنتاج إيصال حقيقي. الحزمة لا تتحقق من هوية المقدم أو نشاط POS أو وسم B2C؛ هذه شروط خادم.

## قراءة حالة الإرسال

```php
$status = app(\AhmedGamal\EtaReceipt\EtaReceipt::class)->submissionStatus($submissionUuid);
```

## سلسلة UUID والتسلسل القانوني

UUID مشتق من SHA-256 للنص التسلسلي المعياري للإيصال بعد تفريغ UUID الخاص به وتضمين previousUUID ورابط الإرجاع عند وجوده. التسلسل التنفيذي وقراءة السلسلة محفوظة للتطبيق المضيف.

## قواعد التحقق

تتحقق الحزمة من حقول الإصدار والأرقام والتواريخ وعلاقات UUID والتبادل والفرع وتجانس POS والقيم الصفرية والنوع P ومضاعفة taxType. لا تتحقق من اشتراطات الخادم.

## أكواد الأخطاء

`BadStructure` و`IncorrectSubmitter` و`MaximumSizeExceeded` و`DuplicateSubmission` مع `Retry-After`.

## الأمن

لا تسجل الأسرار أو المفاتيح أو الدفعة الموقعة أو بيانات العملاء. لا تحاول الحزمة مصادقة callback الوارد. التطبيق المضيف يجب أن يحقق الحالة عبر Get Receipt Details.

## نطاق الحزمة

لا تحتوي الحزمة على migrations أو models أو routes أو controllers أو views أو jobs أو طوابير أو طباعة. قائمة الانتظار وحالة الإيصال وسلسلة UUID بيد المضيف.

## ما لم يتحقق

لا توجد اعتماديات أو شهادة أو حساب POS ولا يتم إثبات قبول ETA لأي توقيع. صفحة ETA تقول إن فحص توقيع الإيصال لن ينشر حتى قرار ETA؛ الحزمة تنتج التوقيع ولا تدعي التحقق منه.

Package scope excludes receipt package downloads, anonymous receipt details, document type lookups and toolkit APIs.

## المصادر

- [Authentication](https://sdk.invoicing.eta.gov.eg/ereceiptapi/01-authenticate-pos/)
- [Submission](https://sdk.invoicing.eta.gov.eg/ereceiptapi/02-submit-receipt/)
- [Receipt v1.2](https://sdk.invoicing.eta.gov.eg/documents/receipt-v1-2/)
- [Types](https://sdk.invoicing.eta.gov.eg/types/)
- [Receipt FAQ](https://sdk.invoicing.eta.gov.eg/receiptissuancefaq/)
- [Serialization](https://sdk.invoicing.eta.gov.eg/document-serialization-approach/)
- [Signature](https://sdk.invoicing.eta.gov.eg/signature-creation/)
- [Notifications](https://sdk.invoicing.eta.gov.eg/ereceiptapi/09-receive-receipt-notifications/)

---

# laravel-eta-ereceipt

## What the package does

This open-source Laravel package builds Egyptian Tax Authority Receipt v1.2 documents, generates the UUID chain, canonicalizes batches, creates CAdES-BES signatures and submits POS batches.

## Requirements

- PHP 8.2+
- Laravel 11, 12 or 13
- `bcmath`, `json` and `openssl`

## Installation

```bash
composer require ahmedgamal/laravel-eta-ereceipt
```

## Publishing the config

```bash
php artisan vendor:publish --tag=eta-ereceipt-config
```

## Environment variables

See `.env.example`; variables use the `ETA_ERECEIPT_` prefix.

## Complete sale receipt example

```php
use AhmedGamal\EtaReceipt\Data\{BranchAddress,Buyer,DocumentType,Header,ItemData,Receipt,Seller,TaxableItem,TaxTotal};
use AhmedGamal\EtaReceipt\Uuid\ReceiptUuid;

$receipt = new Receipt(
 new Header(now()->utc()->format('Y-m-d\TH:i:s\Z'), 'R-001'),
 new DocumentType('s', '1.2'),
 new Seller('113317713','Test Seller','1',new BranchAddress('EG','Cairo','Nasr City','Street','1'),'POS-001',null,'4620'),
 new Buyer('P'),
 [new ItemData('1','Tea','EGS','10001774','EA','1','10.00','10.00','10.00','11.40',[],[], '0','0','0',[new TaxableItem('V001','1.40','V001','14')])],
 '10.00','0','0',[], '10.00','0','11.40',[new TaxTotal('V001','1.40')],'C','0',
);
$receipt = app(ReceiptUuid::class)->chain($receipt, '');
$eta = app(\AhmedGamal\EtaReceipt\EtaReceipt::class);
$signed = $eta->signBatch([$receipt]);
$result = $eta->submit([$receipt]);
```

Only taxpayers with the B2C tag may submit receipts and the POS must be activated. These are server-side conditions the package cannot check.

## Submission status example

```php
$status = app(\AhmedGamal\EtaReceipt\EtaReceipt::class)
    ->submissionStatus($submissionUuid);
```

## UUID chain and canonical serialization

The UUID is the SHA-256 hash of the canonical, flattened, normalized receipt with its own UUID empty. It includes previous UUID and referenceOldUUID for returns. The package leaves chain persistence to the host. Canonicalization is also applied to the entire JSON batch for signing.

The UUID FAQ describes serialize-and-normalize without naming the exact same algorithm. This package assumes the Document Serialization Approach algorithm for both the UUID and batch steps.

## Validator rules

The validator checks unique tax types, issuer and buyer fields, v1.2 structure, receipt number, UTC/future dates, submission window when supplied, UUID/reference rules, branch, exchange rate, sale reference, 64-character UUIDs, POS consistency, zero fees/adjustment and P-buyer threshold. The issuer/token match, POS activation and B2C taxpayer eligibility require ETA server checks.

## Error codes

`BadStructure`, `IncorrectSubmitter`, `MaximumSizeExceeded`, `DuplicateSubmission` with `Retry-After`.

## Security notes

Never log credentials, private keys, passphrases, signed batches or customer data. The inbound notification callback has no package signature verification and is not authenticated by this package; confirm status with Get Receipt Details before trusting it.

## Package scope

No migrations, models, routes, controllers, views, jobs, offline queue or printing. The host owns POS queue, UUID chain and receipt state.

Receipt package downloads, anonymous receipt details, document type lookups and toolkit APIs are out of scope.

## What was not verified

No live credentials, certificate, taxpayer profile or POS registration were used. No ETA acceptance or approval is claimed. The ETA page states receipt signature validation is not deployed until ETA decides to deploy it.

## Sources

- [Authentication](https://sdk.invoicing.eta.gov.eg/ereceiptapi/01-authenticate-pos/)
- [Submission](https://sdk.invoicing.eta.gov.eg/ereceiptapi/02-submit-receipt/)
- [Receipt v1.2](https://sdk.invoicing.eta.gov.eg/documents/receipt-v1-2/)
- [Types](https://sdk.invoicing.eta.gov.eg/types/)
- [Receipt FAQ](https://sdk.invoicing.eta.gov.eg/receiptissuancefaq/)
- [Serialization](https://sdk.invoicing.eta.gov.eg/document-serialization-approach/)
- [Signature](https://sdk.invoicing.eta.gov.eg/signature-creation/)
- [Notifications](https://sdk.invoicing.eta.gov.eg/ereceiptapi/09-receive-receipt-notifications/)
