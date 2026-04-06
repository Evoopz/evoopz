<?php
//  ------------------------------------------------------------------------ //
//                Evoopz - PHP Content Management System                      //
//                    Copyright (c) 2026 Evoopz.org                          //
//                       <http://www.evoopz.org/>                            //
//  ------------------------------------------------------------------------ //
//  This program is free software; you can redistribute it and/or modify     //
//  it under the terms of the GNU General Public License as published by     //
//  the Free Software Foundation; either version 2 of the License, or        //
//  (at your option) any later version.                                      //
//                                                                           //
//  You may not change or alter any portion of this comment or credits       //
//  of supporting developers from this source code or any supporting         //
//  source code which is considered copyrighted (c) material of the          //
//  original comment or credit authors.                                      //
//                                                                           //
//  This program is distributed in the hope that it will be useful,          //
//  but WITHOUT ANY WARRANTY; without even the implied warranty of           //
//  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the            //
//  GNU General Public License for more details.                             //
//                                                                           //
//  You should have received a copy of the GNU General Public License        //
//  along with this program; if not, write to the Free Software              //
//  Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307 USA //
//  ------------------------------------------------------------------------ //

namespace Evoopz\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Request;

/**
 * Modern HTTP Client using Guzzle 7.x
 * 
 * Replaces legacy Snoopy HTTP client
 */
class HttpClient
{
    private Client $client;
    private array $defaultOptions;
    
    public function __construct(array $options = [])
    {
        $this->defaultOptions = array_merge([
            'timeout' => 30,
            'connect_timeout' => 10,
            'verify' => true,
            'headers' => [
                'User-Agent' => 'Evoopz-CMS/1.0'
            ]
        ], $options);
        
        $this->client = new Client($this->defaultOptions);
    }
    
    /**
     * Perform GET request
     */
    public function get(string $url, array $options = []): array
    {
        try {
            $response = $this->client->get($url, $options);
            return $this->formatResponse($response);
        } catch (RequestException $e) {
            return $this->formatError($e);
        }
    }
    
    /**
     * Perform POST request
     */
    public function post(string $url, array $data = [], array $options = []): array
    {
        try {
            $response = $this->client->post($url, array_merge($options, [
                'form_params' => $data
            ]));
            return $this->formatResponse($response);
        } catch (RequestException $e) {
            return $this->formatError($e);
        }
    }
    
    /**
     * Perform JSON POST request
     */
    public function postJson(string $url, array $data = [], array $options = []): array
    {
        try {
            $response = $this->client->post($url, array_merge($options, [
                'json' => $data
            ]));
            return $this->formatResponse($response);
        } catch (RequestException $e) {
            return $this->formatError($e);
        }
    }
    
    /**
     * Perform PUT request
     */
    public function put(string $url, array $data = [], array $options = []): array
    {
        try {
            $response = $this->client->put($url, array_merge($options, [
                'form_params' => $data
            ]));
            return $this->formatResponse($response);
        } catch (RequestException $e) {
            return $this->formatError($e);
        }
    }
    
    /**
     * Perform DELETE request
     */
    public function delete(string $url, array $options = []): array
    {
        try {
            $response = $this->client->delete($url, $options);
            return $this->formatResponse($response);
        } catch (RequestException $e) {
            return $this->formatError($e);
        }
    }
    
    /**
     * Upload file
     */
    public function upload(string $url, array $files, array $data = [], array $options = []): array
    {
        $multipart = [];
        
        // Add files
        foreach ($files as $name => $file) {
            $multipart[] = [
                'name' => $name,
                'contents' => fopen($file, 'r'),
                'filename' => basename($file)
            ];
        }
        
        // Add form data
        foreach ($data as $name => $value) {
            $multipart[] = [
                'name' => $name,
                'contents' => $value
            ];
        }
        
        try {
            $response = $this->client->post($url, array_merge($options, [
                'multipart' => $multipart
            ]));
            return $this->formatResponse($response);
        } catch (RequestException $e) {
            return $this->formatError($e);
        }
    }
    
    /**
     * Set custom headers
     */
    public function setHeaders(array $headers): self
    {
        $this->defaultOptions['headers'] = array_merge(
            $this->defaultOptions['headers'],
            $headers
        );
        $this->client = new Client($this->defaultOptions);
        
        return $this;
    }
    
    /**
     * Set authentication
     */
    public function setAuth(string $username, string $password): self
    {
        $this->defaultOptions['auth'] = [$username, $password];
        $this->client = new Client($this->defaultOptions);
        
        return $this;
    }
    
    /**
     * Format successful response
     */
    private function formatResponse($response): array
    {
        return [
            'success' => true,
            'status' => $response->getStatusCode(),
            'body' => (string) $response->getBody(),
            'headers' => $response->getHeaders(),
            'reason' => $response->getReasonPhrase()
        ];
    }
    
    /**
     * Format error response
     */
    private function formatError(RequestException $e): array
    {
        $response = $e->hasResponse() ? $e->getResponse() : null;
        
        return [
            'success' => false,
            'status' => $response ? $response->getStatusCode() : 0,
            'body' => $response ? (string) $response->getBody() : '',
            'headers' => $response ? $response->getHeaders() : [],
            'reason' => $e->getMessage(),
            'error' => $e->getMessage()
        ];
    }
}
