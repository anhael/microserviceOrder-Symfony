<?php

namespace Services;

use Pinger\PingRequest;
use Pinger\PingResponse;
use Pinger\PingerInterface;
use Spiral\RoadRunner\GRPC\ContextInterface;

class PingerService implements PingerInterface
{

    public function ping(ContextInterface $ctx, PingRequest $in): PingResponse
    {
        $statusCode = 201; //$this->httpClient->get($in->getUrl())->getStatusCode();
        return new PingResponse([
            'status_code' => $statusCode
        ]);
    }
}