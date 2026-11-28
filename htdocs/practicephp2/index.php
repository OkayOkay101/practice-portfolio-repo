<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of HTML and PHP Files in Directory</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #0056b3;
            text-align: center;
            margin-bottom: 30px;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin-bottom: 8px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f9f9f9;
        }

        li a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        li a:hover {
            text-decoration: underline;
            color: #0056b3;
        }

        .empty-list {
            text-align: center;
            color: #888;
            font-style: italic;
        }

        .current-path {
            font-size: 0.9em;
            color: #666;
            margin-top: -15px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Files in This Directory</h1>
        <p class="current-path">Scanning: <?php echo htmlspecialchars(getcwd()); ?></p>

        <?php
        // Get the current directory path
        $currentDirectory = getcwd();

        // Scan for all files in directory
        $items = scandir($currentDirectory);

        // Filter for HTML and PHP files, excluding index.php
        $targetFiles = [];
        foreach ($items as $item) {
            $fullPath = $currentDirectory . DIRECTORY_SEPARATOR . $item;
            if (
                is_file($fullPath) &&
                strtolower($item) !== 'index.php'
            ) {
                $extension = strtolower(pathinfo($item, PATHINFO_EXTENSION));
                if (in_array($extension, ['html', 'htm', 'php'])) {
                    $targetFiles[] = $item;
                }
            }
        }

        if (!empty($targetFiles)) {
            echo '<ul>';
            foreach ($targetFiles as $file) {
                echo '<li><a href="' . htmlspecialchars($file) . '" target="_blank">' . htmlspecialchars($file) . '</a></li>';
            }
            echo '</ul>';
        } else {
            echo '<p class="empty-list">No HTML or PHP files found in this directory.</p>';
        }
        ?>
    </div>
</body>

</html>
