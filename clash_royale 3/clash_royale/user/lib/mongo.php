<?php
declare(strict_types=1);

function mongo_manager()
{
    if (!class_exists('MongoDB\\Driver\\Manager')) {
        throw new RuntimeException('MongoDB extension not installed.');
    }

    $uri = 'mongodb://localhost:27017';
    return new MongoDB\Driver\Manager($uri);
}

function mongo_db_name(): string
{
    return 'cs306_support';
}

function mongo_collection_name(): string
{
    return 'tickets';
}

function mongo_namespace(): string
{
    return mongo_db_name() . '.' . mongo_collection_name();
}
