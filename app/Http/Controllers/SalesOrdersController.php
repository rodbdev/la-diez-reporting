<?php
// app/Http/Controllers/SalesOrdersController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class SalesOrdersController extends Controller
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://mock-api.net/',
            'timeout'  => 30.0,
            'verify'   => false,
        ]);
    }

    /**
     * Get all sales orders from the API and display the JSON response
     */
    public function getSalesOrders()
    {
        try {
            // Make GET request to the API
            $response = $this->client->get('api/agora-fake-mock/SalesOrders', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
            ]);

            // Get the response body
            $body = $response->getBody()->getContents();
            
            // Decode JSON to array
            $data = json_decode($body, true);
            
            // Check if JSON decoding was successful
            if (json_last_error() !== JSON_ERROR_NONE) {
                dd([
                    'error' => 'Invalid JSON response',
                    'raw_response' => $body,
                    'json_error' => json_last_error_msg()
                ]);
            }
            
            // Display the JSON response data
            echo 'aca'.__LINE__;
            dd($data);

        } catch (RequestException $e) {
            // Handle API errors
            if ($e->hasResponse()) {
                $errorBody = $e->getResponse()->getBody()->getContents();
                $errorData = json_decode($errorBody, true);
                
                if (json_last_error() === JSON_ERROR_NONE) {
                    dd($errorData);
                } else {
                    dd([
                        'error' => 'API Error - Non-JSON response',
                        'status_code' => $e->getResponse()->getStatusCode(),
                        'raw_response' => $errorBody
                    ]);
                }
            }
            
            dd([
                'error' => 'Request failed: ' . $e->getMessage(),
                'exception' => get_class($e)
            ]);

        } catch (\Exception $e) {
            // Handle other exceptions
            dd([
                'error' => 'Unexpected error: ' . $e->getMessage(),
                'exception' => get_class($e)
            ]);
        }
    }

    /**
     * Alternative method to test if the endpoint is reachable
     */
    public function testConnection()
    {
        try {
            $response = $this->client->get('api/agora-fake-mock/SalesOrders', [
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ]);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            
            // Check if it's valid JSON
            $data = json_decode($body, true);
            $isJson = (json_last_error() === JSON_ERROR_NONE);
            
            dd([
                'status_code' => $statusCode,
                'is_json' => $isJson,
                'json_error' => $isJson ? null : json_last_error_msg(),
                'content_length' => strlen($body),
                'first_100_chars' => substr($body, 0, 100) . (strlen($body) > 100 ? '...' : ''),
                'headers' => $response->getHeaders()
            ]);

        } catch (\Exception $e) {
            dd([
                'error' => $e->getMessage(),
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Simple method to check if the API endpoint exists
     */
    public function checkEndpoint()
    {
        try {
            // Try a HEAD request first to check if endpoint exists
            $response = $this->client->head('api/agora-fake-mock/SalesOrders', [
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ]);

            dd([
                'endpoint_status' => 'REACHABLE',
                'status_code' => $response->getStatusCode(),
                'headers' => $response->getHeaders()
            ]);

        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                dd([
                    'endpoint_status' => 'REACHABLE BUT ERROR',
                    'status_code' => $e->getResponse()->getStatusCode(),
                    'error' => $e->getMessage()
                ]);
            } else {
                dd([
                    'endpoint_status' => 'UNREACHABLE',
                    'error' => $e->getMessage(),
                    'exception' => get_class($e)
                ]);
            }
        } catch (\Exception $e) {
            dd([
                'endpoint_status' => 'CONNECTION FAILED',
                'error' => $e->getMessage(),
                'exception' => get_class($e)
            ]);
        }
    }
}