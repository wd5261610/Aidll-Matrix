<?php
namespace aliyun\OSS\Credentials;

interface CredentialsProvider
{

    /**
     * @return Credentials
     */
    public function getCredentials();
}