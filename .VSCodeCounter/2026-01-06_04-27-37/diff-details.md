# Diff Details

Date : 2026-01-06 04:27:37

Directory /Users/dionisiusnp/Sites/website-telepacs

Total : 50 files,  3767 codes, 255 comments, 257 blanks, all 4279 lines

[Summary](results.md) / [Details](details.md) / [Diff Summary](diff.md) / Diff Details

## Files
| filename | language | code | comment | blank | total |
| :--- | :--- | ---: | ---: | ---: | ---: |
| [app/Http/Controllers/API/AuthController.php](/app/Http/Controllers/API/AuthController.php) | PHP | 26 | 0 | 7 | 33 |
| [app/Http/Controllers/API/InstanceController.php](/app/Http/Controllers/API/InstanceController.php) | PHP | 26 | 0 | 6 | 32 |
| [app/Http/Controllers/API/SeriesController.php](/app/Http/Controllers/API/SeriesController.php) | PHP | 26 | 0 | 6 | 32 |
| [app/Http/Controllers/API/StudyController.php](/app/Http/Controllers/API/StudyController.php) | PHP | 26 | 0 | 6 | 32 |
| [app/Http/Controllers/DashboardController.php](/app/Http/Controllers/DashboardController.php) | PHP | 7 | 0 | 0 | 7 |
| [app/Http/Controllers/InstanceController.php](/app/Http/Controllers/InstanceController.php) | PHP | 1 | -22 | -5 | -26 |
| [app/Http/Controllers/PatientController.php](/app/Http/Controllers/PatientController.php) | PHP | 75 | 0 | 7 | 82 |
| [app/Http/Controllers/SeriesController.php](/app/Http/Controllers/SeriesController.php) | PHP | 5 | -25 | 1 | -19 |
| [app/Http/Controllers/StudyController.php](/app/Http/Controllers/StudyController.php) | PHP | 5 | -21 | -2 | -18 |
| [app/Models/Instance.php](/app/Models/Instance.php) | PHP | 1 | 0 | 0 | 1 |
| [app/Models/Series.php](/app/Models/Series.php) | PHP | 5 | 0 | 1 | 6 |
| [app/Models/Study.php](/app/Models/Study.php) | PHP | 9 | 0 | 3 | 12 |
| [app/Models/User.php](/app/Models/User.php) | PHP | 1 | 0 | 0 | 1 |
| [bootstrap/app.php](/bootstrap/app.php) | PHP | 1 | 0 | 0 | 1 |
| [composer.json](/composer.json) | JSON | 1 | 0 | 0 | 1 |
| [composer.lock](/composer.lock) | JSON | 1,008 | 0 | 0 | 1,008 |
| [config/app.php](/config/app.php) | PHP | 3 | 0 | 1 | 4 |
| [config/auth.php](/config/auth.php) | PHP | 4 | 0 | 1 | 5 |
| [config/passport.php](/config/passport.php) | PHP | 7 | 30 | 10 | 47 |
| [database/factories/InstanceFactory.php](/database/factories/InstanceFactory.php) | PHP | 175 | 41 | 16 | 232 |
| [database/factories/PatientFactory.php](/database/factories/PatientFactory.php) | PHP | 53 | 20 | 8 | 81 |
| [database/factories/SeriesFactory.php](/database/factories/SeriesFactory.php) | PHP | 127 | 35 | 13 | 175 |
| [database/factories/StudyFactory.php](/database/factories/StudyFactory.php) | PHP | 111 | 36 | 13 | 160 |
| [database/factories/UserFactory.php](/database/factories/UserFactory.php) | PHP | 56 | 18 | 5 | 79 |
| [database/migrations/2025\_12\_10\_182705\_create\_oauth\_auth\_codes\_table.php](/database/migrations/2025_12_10_182705_create_oauth_auth_codes_table.php) | PHP | 26 | 9 | 5 | 40 |
| [database/migrations/2025\_12\_10\_182706\_create\_oauth\_access\_tokens\_table.php](/database/migrations/2025_12_10_182706_create_oauth_access_tokens_table.php) | PHP | 28 | 9 | 5 | 42 |
| [database/migrations/2025\_12\_10\_182707\_create\_oauth\_refresh\_tokens\_table.php](/database/migrations/2025_12_10_182707_create_oauth_refresh_tokens_table.php) | PHP | 24 | 9 | 5 | 38 |
| [database/migrations/2025\_12\_10\_182708\_create\_oauth\_clients\_table.php](/database/migrations/2025_12_10_182708_create_oauth_clients_table.php) | PHP | 29 | 9 | 5 | 43 |
| [database/migrations/2025\_12\_10\_182709\_create\_oauth\_device\_codes\_table.php](/database/migrations/2025_12_10_182709_create_oauth_device_codes_table.php) | PHP | 29 | 9 | 5 | 43 |
| [database/seeders/UserSeeder.php](/database/seeders/UserSeeder.php) | PHP | 23 | 3 | 4 | 30 |
| [resources/js/instances/data-table.js](/resources/js/instances/data-table.js) | JavaScript | 99 | 7 | 8 | 114 |
| [resources/js/patients/data-form.js](/resources/js/patients/data-form.js) | JavaScript | 0 | 0 | 1 | 1 |
| [resources/js/patients/data-table.js](/resources/js/patients/data-table.js) | JavaScript | 332 | 26 | 11 | 369 |
| [resources/js/series/data-table.js](/resources/js/series/data-table.js) | JavaScript | 339 | 28 | 11 | 378 |
| [resources/js/studies/data-table.js](/resources/js/studies/data-table.js) | JavaScript | 347 | 29 | 11 | 387 |
| [resources/views/dashboard.blade.php](/resources/views/dashboard.blade.php) | PHP | 95 | 1 | 13 | 109 |
| [resources/views/instances/index.blade.php](/resources/views/instances/index.blade.php) | PHP | 30 | 0 | 7 | 37 |
| [resources/views/instances/show.blade.php](/resources/views/instances/show.blade.php) | PHP | 30 | 0 | 6 | 36 |
| [resources/views/patients/\_create.blade.php](/resources/views/patients/_create.blade.php) | PHP | 140 | 0 | 8 | 148 |
| [resources/views/patients/\_edit.blade.php](/resources/views/patients/_edit.blade.php) | PHP | 72 | 0 | 3 | 75 |
| [resources/views/patients/index.blade.php](/resources/views/patients/index.blade.php) | PHP | 38 | 0 | 4 | 42 |
| [resources/views/series/index.blade.php](/resources/views/series/index.blade.php) | PHP | 40 | 0 | 4 | 44 |
| [resources/views/series/show.blade.php](/resources/views/series/show.blade.php) | PHP | 97 | 0 | 8 | 105 |
| [resources/views/studies/\_create.blade.php](/resources/views/studies/_create.blade.php) | PHP | 0 | 0 | -1 | -1 |
| [resources/views/studies/index.blade.php](/resources/views/studies/index.blade.php) | PHP | 41 | 0 | 4 | 45 |
| [resources/views/studies/show.blade.php](/resources/views/studies/show.blade.php) | PHP | 65 | 0 | 8 | 73 |
| [resources/views/welcome.blade.php](/resources/views/welcome.blade.php) | PHP | 7 | 0 | 6 | 13 |
| [routes/api.php](/routes/api.php) | PHP | 17 | 3 | 7 | 27 |
| [routes/web.php](/routes/web.php) | PHP | 9 | 0 | 3 | 12 |
| [tests/Feature/ApiLoginTest.php](/tests/Feature/ApiLoginTest.php) | PHP | 51 | 1 | 9 | 61 |

[Summary](results.md) / [Details](details.md) / [Diff Summary](diff.md) / Diff Details