<?php
/**
 * Created by PhpStorm.
 * User: dinisimys
 * Date: 10.01.19
 * Time: 16:45
 */

namespace GlobalHelpers;

use SingletonClasses\GuzzleSingleton;

class ApiRest
{
    protected $url = 'https://api.com';

    protected $json = [];

    protected $method = 'GET';

    protected $headers = [];

    public function addToUrl(string $subUrl)
    {
        $this->url .= $subUrl;
    }

    public function addToHeaders($header,$value)
    {
        $this->headers[$header] = $value;
    }

    public function addToJson($key,$value)
    {
        $this->json[$key] = $value;
    }

    public function setJson($json)
    {
        $this->json = $json;
    }


    public function getUrl()
    {
        return $this->url;
    }

    public function getJson()
    {
        return $this->json;
    }


    /**
     * @return array
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }
    
    /**
     * @param string $method
     */
    public function setMethod(string $method): void
    {
        $this->method = $method;
    }

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return $this->method;
    }

    public function request()
    {
        return GuzzleSingleton::getInstance()->getHttpClient()->request(
            $this->getMethod(),
            $this->getUrl(),
            [
                'headers' => $this->getHeaders(),
                'json' => $this->getJson()
            ]
        );
    }

    public function responseJson()
    {
        $response = $this->request();
        return json_decode($response->getBody()->getContents());
    }
}