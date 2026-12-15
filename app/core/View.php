<?php
// core/View.php​
function render(string $folder,string $view, array $data = [], bool $withLayout = true): void
{
    extract($data);

    require __DIR__ . '/../views/partials/head.php';

    if ($withLayout) {
        require __DIR__ . '/../views/partials/header.php';
    }

    require __DIR__ . "/../views/$folder/$view.php";

    if ($withLayout) {
        require __DIR__ . '/../views/partials/footer.php';
    }

    require __DIR__ . '/../views/partials/foot.php';
}