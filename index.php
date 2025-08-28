<?php
$apiKey = "2223567596074ebca0dab57fed305457"; 
$url = "https://newsapi.org/v2/top-headlines?country=us&category=technology&language=en&pageSize=3&apiKey=$apiKey";


$response = @file_get_contents($url);

if ($response === FALSE || empty($response)) {
    $response = file_get_contents("raw.json");
}

$data = json_decode($response, true);
$articles = $data['articles'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Latest Tech News</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F3F2EC] text-gray-800">

  <!-- Navbar -->
  <nav class="bg-[#E62727] py-4 px-8 shadow-md">
    <h1 class="text-3xl font-bold text-white">News</h1>
  </nav>

<div>

</div>
  <!-- hero -->
  <section class="text-center py-12 px-6">
    <h2 class="text-4xl font-bold text-[#1E93AB] mb-4">News Portal</h2>
    <p class="text-lg text-gray-700 leading-relaxed">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor 
      incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud 
      exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure 
      dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
    </p>
  </section>

  <!-- News Cards -->
  <section class=" relative w-full px-6 pb-12">
    <div class="absolute inset-0 bg-[#F3F2EC]"></div>
    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-white"></div>
    <div class="relative flex flex-row items-center justify-center  gap-[100px]">
      <?php foreach($articles as $article): ?>
        <a href="<?= $article['url'] ?>" class="bg-white w-[300px] rounded-xl min-h-[500px] shadow-lg overflow-hidden flex flex-col">
          <?php if (!empty($article['urlToImage'])): ?>

            <img src="<?= $article['urlToImage'] ?>" alt="News Image" class="h-48 w-full object-cover">
          
            <?php endif; ?>
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="text-xl font-semibold text-[#1E93AB] mb-2"><?= $article['title'] ?></h3>
            <p class="text-gray-700 flex-grow"><?= $article['description'] ?></p>
            <small class="text-gray-500 block mt-3">Source: <?= $article['source']['name'] ?></small>
            
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
    <footer class="bg-[#F3F2EC] py-4 text-center">
    <p class="text-[#E62727]">copyright news</p>
    </footer>
</body>
</html>
