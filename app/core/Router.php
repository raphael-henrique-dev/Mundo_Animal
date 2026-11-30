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

        # dispara um endpoint pra cada rota adicionada, com a rota, controller e ação do routes.php 
        foreach ($this->rotas as [$m, $regex, $controller, $acao]) {

            if ($m === $metodo && preg_match($regex, $uri, $achou)) {
                $params = array_values(array_filter($achou, 'is_string', ARRAY_FILTER_USE_KEY));
                (new $controller())->$acao(...$params); // um POST /clientes/7/atualizar executa (new ClienteController())->update('7') se $params for vazio (GET) ele executa mesmo sem parâmetros
                
                return;
            }
        }

        #caso nenhum endpoint seja encontrado (o return não acontece), retornamos o 404
        http_response_code(404);
        echo '<h1>Página não encontrada (Erro 404)</h1>';
    }
}
