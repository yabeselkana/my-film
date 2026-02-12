<?php

namespace App\Services;

class OmdbService
{
    protected $apiKey;
    protected $baseUrl = 'http://www.omdbapi.com/';

    public function __construct()
    {
        $this->apiKey = env('OMDB_API_KEY');
    }

    public function search($search, $page = 1, $type = null)
    {
        $params = [
            'apikey' => $this->apiKey,
            's' => $search,
            'page' => $page,
            'type' => $type
        ];

        $params = array_filter($params, function($value) {
            return !is_null($value) && $value !== '';
        });

        $query = http_build_query($params);
        
        $url = "{$this->baseUrl}?{$query}";
        return $this->fetch($url);
    }

    public function getDetails($imdbId)
    {
        $url = "{$this->baseUrl}?apikey={$this->apiKey}&i=" . urlencode($imdbId) . "&plot=full";
        return $this->fetch($url);
    }

    protected function fetch($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $output = curl_exec($ch);
        curl_close($ch);

        return json_decode($output, true);
    }
}
