<?php

namespace Yilianyun\Api;

use Yilianyun\Config\YlyConfig;
use Yilianyun\Protocol\YlyRpcClient;

class RpcService{

    protected $client;

    public function __construct($token, YlyConfig $config)
    {
        $this->client = new YlyRpcClient($token, $config);
    }

}