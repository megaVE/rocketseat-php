<?php
    $social_items = [
        [
            "href" => "#",
            "label"=> "YouTube",
            "img_src"=> "img/youtube.png",
        ],
        [
            "href" => "#",
            "label"=> "Facebook",
            "img_src"=> "img/facebook.png",
        ],
        [
            "href" => "#",
            "label"=> "LinkedIn",
            "img_src"=> "img/linkedin.png",
        ],
        [
            "href" => "#",
            "label"=> "Twitter",
            "img_src"=> "img/twitter.png",
        ]
    ];
?>

<section class="flex gap-x-3">
    <div class="flex-1">
        <h1 class="text-3xl font-bold">Oi, meu nome é Vinícius</h1>
        <p class="text-xl leading-6 mt-6">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. A assumenda, mollitia consequatur nesciunt ab harum aut, perspiciatis repellat non delectus velit, nisi amet voluptatem error adipisci beatae repudiandae necessitatibus. Eos!

            Lorem ipsum dolor sit amet consectetur adipisicing elit. Ex in tempore, provident quos saepe ipsa optio quis accusamus doloribus nemo labore voluptas laborum quibusdam accusantium veniam, beatae ut dolorum cumque!
        </p>
        <ul class="flex gap-x-3 mt-3">
            <?php foreach($social_items as $item): ?>
                <li><a href="<?= $item['href'] ?>" target="_blank"><img class="size-8 hover:animate-bounce" src="<?= $item['img_src'] ?>" alt="<?= $item['label']?>"></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="w-1/3 flex items-center justify-center">
        <div>
            <img class="h-72 hover:animate-pulse" src="img/avatar.svg" alt="Avatar">
        </div>
    </div>
</section>