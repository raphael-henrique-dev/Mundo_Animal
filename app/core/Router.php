<?php

class Router
{
    private array $rotas = [];

    public function add(string $metodo, string $padrao, string $controller, string $acao): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $padrao) . '$#';
        $this->rotas[] = [$metodo, $regex, $controller, $acao];
    }

    public function dispatch(string $metodo, string $uri): void
    {
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->rotas as [$m, $regex, $controller, $acao]) {
            if ($m === $metodo && preg_match($regex, $uri, $achou)) {
                $params = array_values(array_filter($achou, 'is_string', ARRAY_FILTER_USE_KEY));
                (new $controller())->$acao(...$params);
                return;
            }
        }

        http_response_code(404);
        echo 'Página não encontrada.';
    }
}
