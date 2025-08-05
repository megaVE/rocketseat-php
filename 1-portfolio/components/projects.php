<?php
    $projects = [

        [
            "title" => "Meu Portfolio",
            "description" => "Meu primeiro Portfolio. Escrito em PHP e HTML.",
            "is_finished" => false,
            "year" => 2021,
            "img_url" => "",
            "stack" => ["HTML", "PHP"]
        ],
        [
            "title" => "Lista de Tarefas",
            "description" => "Lista de Tarefas. Escrito em PHP e HTML.",
            "is_finished" => true,
            "year" => 2022,
            "img_url" => "",
            "stack" => ["HTML", "PHP", "CSS"]
        ],
        [
            "title" => "Controle de Leitura de Vídeos",
            "description" => "Lista de Livros. Escrito em PHP e HTML.",
            "is_finished" => true,
            "year" => 2024,
            "img_url" => "",
            "stack" => ["HTML", "PHP", "CSS"]
        ],
        [
            "title" => "Mais um Projeto",
            "description" => "Projeto secreto em andamento. Escrito em PHP e HTML.",
            "is_finished" => false,
            "year" => 2025,
            "img_url" => "",
            "stack" => ["HTML", "PHP", "CSS"]
        ],
    ];
?>


<section class="space-y-3 py-6" id="projects">
    <h2 class="text-2xl font-bold">Meus Projetos</h2>
    <?php foreach($projects as $project): ?>
        <div class="flex items-center bg-slate-800 rounded-lg p-3">
            <div class="w-1/5">Foto do projeto</div>
            <div class="flex-1 space-y-3">
                <div class="flex gap-3">
                    <h3 class="font-semibold text-xl">
                        <?= $project['title'] ?>
                        <?php if($project['is_finished']): ?>                        
                            <span class="text-xs text-gray-400 opacity-50 italic"> (finalizado em <?= $project['year'] ?>)</span>
                        <?php endif; ?>
                    </h3>
                    <div>
                        <?php foreach($project['stack'] as $tech): ?>                            
                            <span class="bg-fuchsia-400 text-fuchsia-900 rounded-md px-2 py-1 font-semibold text-xs"><?= $tech ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <p class="leading-6">
                    <?= $project['description'] ?>
                </p>
            </div>
        </div>    
    <?php endforeach; ?>
</section>