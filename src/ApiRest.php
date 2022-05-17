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

    protected $fullUrl = '';

    protected $json = [];

    protected $query = [];

    protected $method = 'GET';

    protected $headers = [];

    protected $formParams = [];

    protected $multipart = [];

    protected $body = [];

    protected $httpErrors = true;


    public function addToUrl($subUrl)
    {
        $this->fullUrl .= $subUrl;
    }

    public function addToHeaders($header, $value)
    {
        $this->headers[$header] = $value;
    }

    public function addToJson($key, $value)
    {
        $this->json[$key] = $value;
    }

    public function addToQuery($key, $value)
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


    /**
     * @param string $url
     */
    public function setUrl(string $url): void
    {
        $this->fullUrl = $url;
    }

    public function getUrl()
    {
        return $this->url . $this->fullUrl;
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

    public function addFormParams($key, $value)
    {
        $this->formParams[$key] = $value;
    }

    /**
     * @return array
     */
    public function getMultipart(): array
    {
        return $this->multipart;
    }

    public function addMultipart($key, $value)
    {
        $this->multipart[$key] = $value;
    }

    public function setMultipart(array $multipart)
    {
        $this->multipart = $multipart;
    }


    /**
     * @param array $body
     */
    public function setBody(array $body): void
    {
        $this->body = $body;
    }


    /**
     * @return array
     */
    public function getBody(): array
    {
        return $this->body;
    }

    public function addToBody($key, $value)
    {
        $this->body[$key] = $value;
    }

    public function clear()
    {
        $this->setMethod('GET');
        $this->setQuery([]);
        $this->setJson([]);
        $this->setHeaders([]);
        $this->setFormParams([]);
        $this->setBody([]);
        $this->setUrl('');
    }

    public function request()
    {
        $options = [
            'headers' => $this->getHeaders(),
            'query' => $this->getQuery()
        ];

        if (!empty($this->getBody())) {
            $options['body'] = $this->getBody();
        } elseif (!empty($this->getJson())) {
            $options['json'] = $this->getJson();
        } elseif (!empty($this->getFormParams())) {
            $options['form_params'] = $this->getFormParams();
        } elseif (!empty($this->getMultipart())) {
            $options['multipart'] = $this->getMultipart();
        }

        $options['http_errors'] = $this->httpErrors;

        $url = $this->getUrl();
        $method = $this->getMethod();
        $this->clear();

        $response = GuzzleSingleton::getInstance()->getHttpClient()->request(
            $method,
            $url,
            $options
        );

        return $response;
    }

    public function responseJson()
    {
        $response = $this->request();
        return json_decode($response->getBody()->getContents(), true);
    }

    public function mergeQuery($query)
    {
        $this->query = array_merge($this->query, $query);
    }
}
