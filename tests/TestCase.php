<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /** Safety: tests refresh the database, so never run them on a real one. */
    protected function setUpTraits()
    {
        $db = (string) config('database.connections.' . config('database.default') . '.database');

        if (!str_ends_with($db, '_test')) {
            throw new \RuntimeException("Refusing to run tests on database [$db]. Its name must end with _test.");
        }

        return parent::setUpTraits();
    }
}
