# Batch 16 — dependency audit

Compared the manifests and lockfiles from legacy `master` (`3cae97f5`) and the current
`dev-template` baseline (`331222da`). Checked application imports and configuration, Composer
platform requirements, the installed npm toolchain, and the upstream advisory reports on
2026-12-14. This batch records findings. Dependency changes require a separate owner decision.

## Migration decisions

| Area | Legacy baseline | Target and decision |
| --- | --- | --- |
| PHP and Yii | PHP >=8.0.1, Yii 2.0.49.4 | PHP ^8.4, Yii 2.0.55. All locked platform requirements passed on PHP 8.4.28. |
| Identity and roles | `esnanta/dektrium-user` and `esnanta/dektrium-rbac` | Both are absent from the target manifests, lockfile and active PHP code. Continue using template user, profile, token, AuthClient and Yii RBAC. |
| Model and generator | Mootensai enhanced Gii, locking validator, relations and UUID packages. Legacy also uses Kartik Gii. | Those generators and all Mootensai packages are absent. Yii Gii 2.2.7 is already installed and its console help loads. Extend it for Batch 17 and keep business logic and native optimistic locking in project models. |
| UI | Legacy declares both Bootstrap 4 and 5 and several specific Kartik widgets. | Keep template Bootstrap 4 with AdminLTE 3. Preserve the existing Kartik date and datetime widgets in active forms. Evaluate legacy widgets when their screens are ported. |
| Email | Yii Symfony Mailer 2.0.4 backed by Symfony Mailer 6.0.19. | Target uses Yii Swiftmailer 2.1.3 and Swiftmailer 6.3.0. Replace during Batch 34, subject to owner approval and compatibility checks. |
| npm | No root Node manifest on the legacy comparison branch. | The target lockfile matches 15 direct development dependencies. Node 24.23.0 and npm 11.21.3 built both frontend and backend bundles in a temporary directory. Webpack reported eight warnings about LESS mixin syntax, unset build mode, and the size of an SVG asset. |

Swiftmailer is abandoned. The target still configures it in
[`common/config/base.php`](../common/config/base.php) and directly constructs its message in
[`SendEmailCommand.php`](../common/commands/SendEmailCommand.php). Preserve both view-based
composition and explicit HTML/plain text message bodies. Verify signup, password reset,
verification resend, test file transport, SMTP and delivery failure behavior. The Yii extension
and Symfony transport serve separate roles. Use the project’s configured mailer to construct
messages. [Packagist status](https://packagist.org/packages/swiftmailer/swiftmailer),
[Yii Symfony Mailer](https://github.com/yiisoft/yii2-symfonymailer).

`trntv/cheatsheet` is also marked abandoned by Composer. The template still uses its time
helper in login and several user email flows. Keep it during the generator work. Any later
replacement should account for the owner's instruction to preserve `backend/models/LoginForm.php`.

## Advisory baseline

| Tool | Locked findings | Follow-up scope |
| --- | --- | --- |
| Composer | Eight advisories across `guzzlehttp/guzzle` 7.16.0, `guzzlehttp/psr7` 2.13.2 and `masterminds/html5` 2.11.0. Severity is low or medium. | Review Guzzle and PSR-7 as runtime dependencies first. HTML5 enters through development test tooling via Symfony DomCrawler. |
| npm | Seven moderate affected packages in the CSS build chain under `css-minimizer-webpack-plugin`. The direct advisory records are on `css-what`. | Review the transitive chain and compatible releases. The registry suggested a major downgrade of the CSS minimizer, which needs build verification before any adoption. |

Composer audit exited with findings. npm audit also exited with findings at its default
threshold. The repository's npm CI threshold is high and this audit reported no high or critical
items. The advisory counts record affected versions. Application reachability was outside this
dependency comparison. [Guzzle advisories](https://github.com/guzzle/guzzle/security/advisories),
[PSR-7 advisories](https://github.com/guzzle/psr7/security/advisories),
[HTML5 advisories](https://github.com/Masterminds/html5-php/security/advisories),
[CSS selector advisory](https://github.com/advisories/GHSA-4x64-245j-54h4).

## Readiness for Batch 17

Composer manifest validation, locked PHP platform checks, npm top-level dependency checks and
console Gii bootstrap passed. The generator can use existing Yii Gii with project-scoped templates.
Verify preview mode, generated file ownership and overwrite protection in Batch 17. No package
addition or upgrade is needed for that work.
