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
    
    protected $query = [];

    protected $method = 'GET';

    protected $headers = [];

    protected $formParams = [];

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

    public function addToQuery($key,$value)
    {
        $this->query[$key] = $value;
    }


    /**
     * @param array $query
     */
    public function setQuery(array $query): void
    {
        $this->query = $query;
    }


    /**
     * @return array
     */
    public function getQuery(): array
    {
        return $this->query;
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

    /**
     * @param array $headers
     */
    public function setHeaders(array $headers): void
    {
        $this->headers = $headers;
    }


    /**
     * @param array $formParams
     */
    public function setFormParams(array $formParams): void
    {
        $this->formParams = $formParams;
    }

    /**
     * @return array
     */
    public function getFormParams(): array
    {
        return $this->formParams;
    }

    public function addFormParams($key,$value): array
    {
        return $this->formParams[$key] = $value;
    }

    public function clear()
    {
        $this->setQuery([]);
        $this->setJson([]);
        $this->setHeaders([]);
        $this->setFormParams([]);
    }

    public function request()
    {
        $response = GuzzleSingleton::getInstance()->getHttpClient()->request(
            $this->getMethod(),
            $this->getUrl(),
            [
                'headers' => $this->getHeaders(),
                'json' => $this->getJson(),
                'query' => $this->getQuery(),
                'form_params' => $this->getFormParams()
            ]
        );
        $this->clear();
        return $response;
    }

    public function responseJson()
    {
        $response = $this->request();
        return json_decode($response->getBody()->getContents(),true);
    }
}