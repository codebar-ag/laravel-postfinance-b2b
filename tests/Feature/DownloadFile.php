<?php

namespace CodebarAg\PostfinanceB2B\Tests\Feature;

use CodebarAg\PostfinanceB2B\Client\PostfinanceClientFactory;
use CodebarAg\PostfinanceB2B\Client\Type\GetInvoicePayer;

it('b2b service downloadFile test', function () {

    $config = config('postfinance-b2b');

    $payerId = config('postfinance-b2b.tests.payer_id');
    $billerId = config('postfinance-b2b.tests.biller_id');
    $transactionId = config('postfinance-b2b.tests.transaction_id');
    $fileType = config('postfinance-b2b.tests.file_type');

    $client = PostfinanceClientFactory::factory($config);
    $client->downloadFile(new GetInvoicePayer($payerId, $billerId, $transactionId, $fileType));

})->group('live', 'get', 'test')->only();
