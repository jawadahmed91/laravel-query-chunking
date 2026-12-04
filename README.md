# Update a working set in bounded ID-ordered chunks

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer. Enable PDO SQLite to run this repository's standalone tests.
2. Copy `BackfillMarker.php` to `app/Services/BackfillMarker.php`. Change its namespace to `App\Services` and import `App\Services\BackfillMarker` wherever you use it.
3. Create or adapt an `items` table with numeric primary key and a non-null `processed` flag. Add an index for the status if query plans show a benefit.
4. Inject BackfillMarker into an Artisan command. Capture the maximum eligible ID at the start so the run has a fixed upper bound.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $maxId = (int) \Illuminate\Support\Facades\DB::table('items')->max('id');
   $marked = app(BackfillMarker::class)->mark($maxId);
   ~~~

6. Seed more than 100 unprocessed rows, run the command twice, and verify the second run processes zero existing rows. Copy `BackfillMarkerTest.php` to `tests/Unit/BackfillMarkerTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=BackfillMarkerTest`.

[Laravel documentation](https://laravel.com/docs/13.x/queries)
