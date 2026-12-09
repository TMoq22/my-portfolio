<?php
// core/View.php​
function render(string $view, array $data = [], bool $withLayout = true): void
{
    extract($data);

    if ($withLayout) {
        require __DIR__ . '/../views/partials/header.php';
    }

    require __DIR__ . "/../views/$view.php";

    if ($withLayout) {
        require __DIR__ . '/../views/partials/footer.php';
    }
}