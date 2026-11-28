<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulbasaur Info</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .pokemon-card {
            margin: 30px auto;
            max-width: 800px;
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        pre {
            background: #f1f1f1;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="pokemon-card">
        <h1 class="mb-4">🌿 Bulbasaur Details</h1>

        <?php
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://pokeapi.co/api/v2/pokemon/bulbasaur");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo '<div class="alert alert-danger">Error: ' . curl_error($ch) . '</div>';
        } else {
            $data = json_decode($response, true);

            echo "<h4>✅ Basic Info</h4>";
            echo "<ul class='list-group mb-4'>";
            echo "<li class='list-group-item'><strong>Name:</strong> " . ucfirst($data['name']) . "</li>";
            echo "<li class='list-group-item'><strong>Height:</strong> " . htmlspecialchars((string)$data['height'], ENT_QUOTES, 'UTF-8') . "</li>";
            echo "<li class='list-group-item'><strong>Weight:</strong> " . htmlspecialchars((string)$data['weight'], ENT_QUOTES, 'UTF-8') . "</li>";
            echo "<li class='list-group-item'><strong>Base Experience:</strong> " . htmlspecialchars((string)$data['base_experience'], ENT_QUOTES, 'UTF-8') . "</li>";
            echo "</ul>";

            echo "<h4>📦 Full JSON Response</h4>";
            echo "<pre>" . json_encode($data, JSON_PRETTY_PRINT) . "</pre>";
        }

        curl_close($ch);
        ?>
    </div>
</div>

</body>
</html>
