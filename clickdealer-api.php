<?php
class ClickDealerAPI {
    private $apiKey;
    private $apiUrl;
    private $affiliateId;
    private $timeout;
    
    public function __construct() {
        $settingsFile = __DIR__ . '/api-settings.json';
        
        if (file_exists($settingsFile)) {
            $jsonContent = @file_get_contents($settingsFile);
            if ($jsonContent) {
                $config = json_decode($jsonContent, true);
                if (is_array($config)) {
                    $this->apiKey = $config['api_key'] ?? '';
                    $this->apiUrl = $config['api_url'] ?? 'https://api.clickdealer.com/api/v1/';
                    $this->affiliateId = $config['affiliate_id'] ?? '';
                    $this->timeout = $config['timeout'] ?? 30;
                } else {
                    $this->setDefaults();
                }
            } else {
                $this->setDefaults();
            }
        } else {
            $this->setDefaults();
        }
    }
    
    private function setDefaults() {
        $this->apiKey = '';
        $this->apiUrl = 'https://api.clickdealer.com/api/v1/';
        $this->affiliateId = '';
        $this->timeout = 30;
    }
    
    // Check if API is configured
    public function isConfigured() {
        return !empty($this->apiKey) && !empty($this->affiliateId);
    }
    
    // Make API request
    private function makeRequest($endpoint, $params = []) {
        if (!$this->isConfigured()) {
            return ['success' => false, 'error' => 'API not configured'];
        }
        
        // Add API key and affiliate ID to params
        $params['api_key'] = $this->apiKey;
        $params['affiliate_id'] = $this->affiliateId;
        
        $url = $this->apiUrl . $endpoint . '?' . http_build_query($params);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['success' => false, 'error' => $error];
        }
        
        if ($httpCode !== 200) {
            return ['success' => false, 'error' => 'HTTP ' . $httpCode];
        }
        
        $data = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['success' => false, 'error' => 'Invalid JSON response'];
        }
        
        return ['success' => true, 'data' => $data];
    }
    
    // Get statistics for date range
    public function getStatistics($startDate, $endDate, $groupBy = 'day') {
        $params = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'group_by' => $groupBy
        ];
        
        return $this->makeRequest('statistics', $params);
    }
    
    // Get conversions for date range
    public function getConversions($startDate, $endDate, $status = 'all') {
        $params = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        if ($status !== 'all') {
            $params['status'] = $status;
        }
        
        return $this->makeRequest('conversions', $params);
    }
    
    // Get offers list
    public function getOffers($status = 'active') {
        $params = ['status' => $status];
        return $this->makeRequest('offers', $params);
    }
    
    // Get campaign details
    public function getCampaign($campaignId) {
        return $this->makeRequest('campaigns/' . $campaignId, []);
    }
    
    // Validate conversion by click_id
    public function validateConversion($clickId) {
        $params = ['click_id' => $clickId];
        return $this->makeRequest('conversions/validate', $params);
    }
}
?>
