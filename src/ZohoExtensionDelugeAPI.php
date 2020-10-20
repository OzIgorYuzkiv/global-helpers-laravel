<?php

namespace GlobalHelpers;

/**
 * Docs: https://www.zoho.com/developer/help/extensions/rest-api.html
 * Class ZohoExtensionDelugeAPI
 * @package GlobalHelpers
 */
class ZohoExtensionDelugeAPI extends ApiRest
{
    protected $url = 'https://platform.zoho.com/crm/v2/';

    protected $extensionNameSpace = null;

    protected $zApiKey = null;

    private static $instance = null;

    public static function getInstance()
    {
        if (null === self::$instance)
        {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __clone() {}

    private function __construct() {}

    /**
     * @param string $extensionNameSpace
     * @return $this
     */
    public function setExtensionNameSpace(string $extensionNameSpace)
    {
        $this->extensionNameSpace = $extensionNameSpace;
        return $this;
    }

    /**
     * @param string $zApiKey
     * @return $this
     */
    public function setZApiKey(string $zApiKey)
    {
        $this->zApiKey = $zApiKey;
        return $this;
    }


    public function responseJson()
    {
        $this->addToQuery('zapikey',$this->zApiKey);
        $this->addToQuery('auth_type','apikey');
        return parent::responseJson();
    }

    public function executeFuntion($function,$query = [],$json = [],$body = [])
    {
        $this->addToUrl('functions/'.$this->extensionNameSpace.$function.'/actions/execute');
        $this->setMethod('POST');
        if(!empty($query)) {
            $this->setQuery($query);
        }
        if(!empty($json)) {
            $this->setJson($json);
        } elseif (!empty($body)) {
            $this->setBody($body);
        }
        return $this->responseJson();
    }
}
