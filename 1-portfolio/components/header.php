<?php
    $section_item = [
        [
            "href" =>  "#projects",
            "label" => "Projects",
        ],
        [
            "href" =>  "#",
            "label" => "GitHub",
        ],
        [
            "href" =>  "#",
            "label" => "LinkedIn",
        ],
        [
            "href" =>  "#",
            "label" => "Twitter",
        ]
    ];
?>

<header class="mx-auto max-w-screen-lg px-3 py-6 flex items-center justify-between">
    <div class="font-bold text-xl text-cyan-600">
        Meu Portfólio
    </div>
    <div>
        <ul class="flex gap-x-3 font-medium">
            <?php foreach($section_item as $item): ?>
                <li><a href="<?= $item['href'] ?>" class="hover:underline"><?= $item['label']?></a></li>
            <?php endforeach ?>
        </ul>
    </div>
</header>