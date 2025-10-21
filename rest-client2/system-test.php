<?php
// system-test.php
// White Box Testing untuk OMDb API

function testOmdbApi($title, $apiKey) {
    $url = "http://www.omdbapi.com/?t=" . urlencode($title) . "&apikey=" . $apiKey;

    try {
        $response = @file_get_contents($url);
        if ($response === FALSE) {
            throw new Exception("Gagal mengakses API");
        }

        $data = json_decode($response, true);
        if (isset($data['Error'])) {
            throw new Exception($data['Error']);
        }

        echo "PASS: Data film berhasil diambil<br>";

    } catch (Exception $e) {
        if (str_contains($e->getMessage(), "Invalid API key")) {
            echo "PASS: Invalid API key terdeteksi dan ditangani dengan benar<br>";
        } else {
            echo "FAIL: " . $e->getMessage() . "<br>";
        }
    }
}

// Jalankan test
echo "<h3>White Box Testing – OMDb API</h3>";
testOmdbApi("Inception", "2594ff6f");      // WB_OMDB_001
testOmdbApi("Inception", "2594ff6f");    // WB_OMDB_002
testOmdbApi("asdjklqwe", "2594ff6fY");      // WB_OMDB_003
?>
