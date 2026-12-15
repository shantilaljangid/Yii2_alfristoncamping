<?php
namespace common\components;

use Yii;
use yii\base\Component;

class GoogleReviews extends Component
{
    public $apiKey;
    public $placeId;
    public $cacheDuration = 3600;

    public function getRating(): array
    {
        $cacheKey = 'google_rating_' . $this->placeId;

        return Yii::$app->cache->getOrSet($cacheKey, function () {
            return $this->fetchFromApi();
        }, $this->cacheDuration);
    }

    private function fetchFromApi(): array
    {
        $url = "https://maps.googleapis.com/maps/api/place/details/json?"
             . http_build_query([
                 'place_id' => $this->placeId,
                 'fields'   => 'rating,user_ratings_total,name',
                 'key'      => $this->apiKey,
             ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        if (isset($data['result'])) {
            return [
                'rating'     => $data['result']['rating'] ?? 0,
                'total'      => $data['result']['user_ratings_total'] ?? 0,
                'name'       => $data['result']['name'] ?? '',
                'fetched_at' => date('Y-m-d H:i:s'),
            ];
        }

        return ['rating' => 0, 'total' => 0, 'name' => '', 'fetched_at' => null];
    }
}