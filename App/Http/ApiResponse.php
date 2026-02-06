<?php namespace Lucifer\Http;

class ApiResponse {
    public function __construct(
        private array $responseData = []
    ) {}

    public function addJson(string $_key, mixed $_value): self
    {
        $this->responseData[$_key] = $_value;
        return $this;
    }

    public function send(int $_statusCode = 200): void
    {
        http_response_code($_statusCode);
        echo json_encode($this->responseData);
        exit();
    }
}