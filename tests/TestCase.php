<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase {

    use CreatesApplication;
    
    protected function setUp(): void {

        parent::setUp();
        DB::delete("delete from packets");
        DB::delete("delete from sellers");
        DB::delete("delete from couriers");
        DB::delete("delete from areas");
        DB::delete("delete from users");
    }
}
