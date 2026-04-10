<?php

$url = "https://mynxlubykylncinttggu.supabase.co/auth/v1/token?grant_type=password";
$apikey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15bnhsdWJ5a3lsbmNpbnR0Z2d1Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjUxODg2NzAsImV4cCI6MjA4MDc2NDY3MH0.Z-zqiD6_tjnF2WLU167z7jT5NzZaG72dWH0dpQW1N-Y";

$data = [
    "email" => "erichfr1@hotmail.com",
    "password" => ""
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "apikey: $apikey"
]);

$response = curl_exec($ch);

$result = json_decode($response, true);

if (isset($result['access_token'])) {
    echo "Sucesso! Seu Token é: " . $result['access_token'];
} else {
    echo "Erro na autenticação!\n";
    echo "Resposta da API: " . $response; 
}