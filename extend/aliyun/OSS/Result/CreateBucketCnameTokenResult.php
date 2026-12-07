<?php

namespace aliyun\OSS\Result;

use aliyun\OSS\Model\CnameTokenInfo;

class CreateBucketCnameTokenResult extends Result
{
    /**
     * @return CnameConfig
     */
    protected function parseDataFromResponse()
    {
        $content = $this->rawResponse->body;
        $info = new CnameTokenInfo();
        $info->parseFromXml($content);
        return $info;
    }
}