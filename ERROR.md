# Illuminate\Database\QueryException - Internal Server Error

SQLSTATE[23000]: Integrity constraint violation: 1452 Cannot add or update a child row: a foreign key constraint fails (`eduquiz`.`quizzes`, CONSTRAINT `quizzes_quiz_category_id_foreign` FOREIGN KEY (`quiz_category_id`) REFERENCES `quiz_categories` (`id`) ON DELETE CASCADE) (Connection: mysql, Host: 127.0.0.1, Port: 3306, Database: eduquiz, SQL: insert into `quizzes` (`quiz_name`, `quiz_category_id`, `user_id`, `question_count`, `start_limit`, `end_limit`, `quiz_status`, `retry`, `token`, `point_setting`, `updated_at`, `created_at`) values (asdasdsad, 3, 1, 5, 2026-01-27T09:24, 2026-01-27T09:24, active, 1, 83E202, 100, 2026-01-27 02:24:24, 2026-01-27 02:24:24))

PHP 8.5.2
Laravel 12.46.0
admin.localhost:8000

## Stack Trace

0 - vendor\laravel\framework\src\Illuminate\Database\Connection.php:831
1 - vendor\laravel\framework\src\Illuminate\Database\Connection.php:787
2 - vendor\laravel\framework\src\Illuminate\Database\MySqlConnection.php:42
3 - vendor\laravel\framework\src\Illuminate\Database\Query\Processors\MySqlProcessor.php:35
4 - vendor\laravel\framework\src\Illuminate\Database\Query\Builder.php:3897
5 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Builder.php:2235
6 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Model.php:1436
7 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Model.php:1401
8 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Model.php:1240
9 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Builder.php:1219
10 - vendor\laravel\framework\src\Illuminate\Support\helpers.php:390
11 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Builder.php:1218
12 - vendor\laravel\framework\src\Illuminate\Support\Traits\ForwardsCalls.php:23
13 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Model.php:2540
14 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Model.php:2556
15 - app\Http\Controllers\QuizzesController.php:74
16 - vendor\laravel\framework\src\Illuminate\Routing\ControllerDispatcher.php:46
17 - vendor\laravel\framework\src\Illuminate\Routing\Route.php:265
18 - vendor\laravel\framework\src\Illuminate\Routing\Route.php:211
19 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:822
20 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:180
21 - app\Http\Middleware\EnsureUserDomain.php:30
22 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
23 - app\Http\Middleware\EnsureAdminDomain.php:30
24 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
25 - vendor\spatie\laravel-permission\src\Middleware\RoleMiddleware.php:37
26 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
27 - app\Http\Middleware\UserActivity.php:26
28 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
29 - vendor\laravel\framework\src\Illuminate\Routing\Middleware\SubstituteBindings.php:50
30 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
31 - vendor\laravel\framework\src\Illuminate\Auth\Middleware\Authenticate.php:63
32 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
33 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken.php:87
34 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
35 - vendor\laravel\framework\src\Illuminate\View\Middleware\ShareErrorsFromSession.php:48
36 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
37 - vendor\laravel\framework\src\Illuminate\Session\Middleware\StartSession.php:120
38 - vendor\laravel\framework\src\Illuminate\Session\Middleware\StartSession.php:63
39 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
40 - vendor\laravel\framework\src\Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse.php:36
41 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
42 - vendor\laravel\framework\src\Illuminate\Cookie\Middleware\EncryptCookies.php:74
43 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
44 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:137
45 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:821
46 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:800
47 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:764
48 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:753
49 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:200
50 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:180
51 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TransformsRequest.php:21
52 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull.php:31
53 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
54 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TransformsRequest.php:21
55 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TrimStrings.php:51
56 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
57 - vendor\laravel\framework\src\Illuminate\Http\Middleware\ValidatePostSize.php:27
58 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
59 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance.php:109
60 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
61 - vendor\laravel\framework\src\Illuminate\Http\Middleware\HandleCors.php:48
62 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
63 - vendor\laravel\framework\src\Illuminate\Http\Middleware\TrustProxies.php:58
64 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
65 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\InvokeDeferredCallbacks.php:22
66 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
67 - vendor\laravel\framework\src\Illuminate\Http\Middleware\ValidatePathEncoding.php:26
68 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
69 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:137
70 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:175
71 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:144
72 - vendor\laravel\framework\src\Illuminate\Foundation\Application.php:1220
73 - public\index.php:20
74 - vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php:23

## Request

POST /dashboard/quizzes

## Headers

* **host**: admin.localhost:8000
* **connection**: keep-alive
* **content-length**: 428
* **cache-control**: max-age=0
* **sec-ch-ua**: "Not(A:Brand";v="8", "Chromium";v="144", "Google Chrome";v="144"
* **sec-ch-ua-mobile**: ?0
* **sec-ch-ua-platform**: "Windows"
* **origin**: http://admin.localhost:8000
* **content-type**: application/x-www-form-urlencoded
* **upgrade-insecure-requests**: 1
* **user-agent**: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36
* **accept**: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7
* **sec-fetch-site**: same-origin
* **sec-fetch-mode**: navigate
* **sec-fetch-user**: ?1
* **sec-fetch-dest**: document
* **referer**: http://admin.localhost:8000/dashboard/quizzes/create
* **accept-encoding**: gzip, deflate, br, zstd
* **accept-language**: en-US,en;q=0.9,id;q=0.8,ms;q=0.7
* **cookie**: XSRF-TOKEN=eyJpdiI6IjZKQiswY0t0VWJUblpDN1VVUlpxY0E9PSIsInZhbHVlIjoieWJUUWlvdnhxT1ZOUjF6UzBqYVJYT0hpMUtPZGZXSUNlcmZEaWJCaG9KUnNneEhnS005YVdoRDFtYlMyd1BVWTRxMGQ2QTd4T1pMcGx0R1puUWE4M1VnSzloaDAvZlE4SmsraTQ1ZEh0aW1Kd1dnaG8yVlEvTGU4bHYreFBYeTgiLCJtYWMiOiJjMTc3YTRiOWUzOTM1NGQ1YjhkYTNmZmQ1N2Y5OWRiMTdmZGRmOWI2OTU2MWNhM2RhMTZlMGE5YjA2NWVjZjdhIiwidGFnIjoiIn0%3D; laravel-session=eyJpdiI6InV0bk1qN1IyYjIraFhwUWpzeTEyQnc9PSIsInZhbHVlIjoiL3lsM1B1anNoZXdTamU0dlZXSzFoSE5aRmI0TXh6VHRLRnNFME5WTUtzd01YZTVSWHNQWnphdjBTZXBqekkxY3phVWFUUXh1YU1GVHYwOEN6ZUEvU2pzNnR1SUlJeEJzdGNPdXNwZ2xKNmVaNU5BTnJZREhvVnVjeFJ6bGZqcFMiLCJtYWMiOiIwNjlmZTg5Nzk3ODZiODllMTVlNWU4MDRhZjQyMjlmZGU3MjllN2JiNzkwODU0NTY1ZTY2NzYwNTA2NmQ4OWJkIiwidGFnIjoiIn0%3D

## Route Context

controller: App\Http\Controllers\QuizzesController@store
route name: quizzes.store
middleware: web, auth, role:admin, admin.domain, user.domain

## Route Parameters

No route parameter data available.

## Database Queries

* mysql - select * from `sessions` where `id` = 'qMGQFxIctv3xCrSCjg3K1WqQI9aLGNRK2GsDbgf5' limit 1 (21.33 ms)
* mysql - select * from `users` where `id` = 1 limit 1 (0.73 ms)
* mysql - insert into `cache` (`expiration`, `key`, `value`) values (1769480964, 'laravel-cache-user-is-online-1', 'b:1;') on duplicate key update `expiration` = values(`expiration`), `key` = values(`key`), `value` = values(`value`) (4.07 ms)
* mysql - select `roles`.*, `model_has_roles`.`model_id` as `pivot_model_id`, `model_has_roles`.`role_id` as `pivot_role_id`, `model_has_roles`.`model_type` as `pivot_model_type` from `roles` inner join `model_has_roles` on `roles`.`id` = `model_has_roles`.`role_id` where `model_has_roles`.`model_id` in (1) and `model_has_roles`.`model_type` = 'App\Models\User' (0.64 ms)
* mysql - select count(*) as aggregate from `question_categories` where `id` = '3' (1.13 ms)
