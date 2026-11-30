<?php

/**
 * Controller base das 4 entidades. os filhos possuem:
 *   - propriedades (model, rota, entidade, título...)
 *   - campos()  -> definição dos campos (usada na validação, na tabela e no modal)
 *   - filtros() -> filtros do relatório
 */
abstract class CrudController extends Controller
{
    protected string $model;            // classe do model, ex.: Cliente
    protected string $rota;             // ex.: /clientes
    protected string $entidade;         // ex.: cliente (casa com data-entity do HTML)
    protected string $titulo;           // ex.: Clientes
    protected string $rotuloSingular;   // ex.: Cliente

    // comentário pro vscode entender a estrutura do array/objeto
    /** @return array<int, array{name:string,label:string,type:string,required?:bool,opcoes?:array,exibir?:string}> */
    abstract protected function campos(): array;

    /** @return array<int, array{id:string,rotulo:string,tipo:string,coluna:int}> tipo: texto|igual|data-de|data-ate */
    protected function filtros(): array {
        return [];
    }

    protected function linhas(): array {
        return ($this->model)::todos();
    }

    // GET /entidade  -> tabela + relatório
    public function index(): void {
        $this->view('crud/index', [
            'titulo'         => $this->titulo,
            'entidade'       => $this->entidade,
            'rota'           => $this->rota,
            'rotuloSingular' => $this->rotuloSingular,
            'campos'         => $this->campos(),
            'filtros'        => $this->filtros(),
            'linhas'         => $this->linhas(),
        ]);
    }

    // GET /entidade/{id}  -> consulta (JSON)
    public function show(string $id): void
    {
        $registro = ($this->model)::achar((int) $id);
        if (!$registro) {
            $this->json(['ok' => false, 'mensagem' => 'Registro não encontrado.'], 404);
        }
        $this->json(['ok' => true, 'dados' => $registro]);
    }

    // POST /entidade  -> cadastro
    public function store(): void
    {
        $dados = $this->validar($_POST);
        try {
            ($this->model)::criar($dados);
        } catch (PDOException $ex) {
            $this->json(['ok' => false, 'mensagem' => 'Já existe um registro com esse valor único (CPF, matrícula ou código).'], 409);
        }
        $this->json(['ok' => true]);
    }

    // POST /entidade/{id}/atualizar  -> alteração
    public function update(string $id): void
    {
        if (!($this->model)::achar((int) $id)) {
            $this->json(['ok' => false, 'mensagem' => 'Registro não encontrado.'], 404);
        }
        $dados = $this->validar($_POST);
        try {
            ($this->model)::atualizar((int) $id, $dados);
        } catch (PDOException $ex) {
            $this->json(['ok' => false, 'mensagem' => 'Já existe um registro com esse valor único (CPF, matrícula ou código).'], 409);
        }
        $this->json(['ok' => true]);
    }

    // POST /entidade/{id}/remover  -> remoção
    public function destroy(string $id): void
    {
        try {
            $removido = ($this->model)::remover((int) $id);
        } catch (PDOException $ex) {
            $this->json(['ok' => false, 'mensagem' => 'Não é possível remover: o registro está vinculado a atendimentos.'], 409);
        }
        if (!$removido) {
            $this->json(['ok' => false, 'mensagem' => 'Registro não encontrado.'], 404);
        }
        $this->json(['ok' => true]);
    }

    // Valida $entrada conforme campos(); em caso de erro responde 422 e encerra
    protected function validar(array $entrada): array
    {
        $dados = [];
        $erros = [];

        foreach ($this->campos() as $c) {
            $nome = $c['name'];
            $v = trim((string) ($entrada[$nome] ?? ''));

            if ($v === '') {
                if ($c['required'] ?? true) {
                    $erros[$nome] = 'Campo obrigatório.';
                }
                $dados[$nome] = null;
                continue;
            }

            switch ($c['type']) {
                case 'email':
                    if (!filter_var($v, FILTER_VALIDATE_EMAIL)) $erros[$nome] = 'E-mail inválido.';
                    break;
                case 'number':
                    if (!is_numeric($v) || (float) $v < 0) $erros[$nome] = 'Informe um número válido (maior ou igual a 0).';
                    break;
                case 'date':
                    $d = DateTime::createFromFormat('Y-m-d', $v);
                    if (!$d || $d->format('Y-m-d') !== $v) $erros[$nome] = 'Data inválida.';
                    break;
                case 'select':
                    $validos = array_map(fn($o) => (string) $o['valor'], $c['opcoes'] ?? []);
                    if (!in_array($v, $validos, true)) $erros[$nome] = 'Opção inválida.';
                    break;
            }
            $dados[$nome] = $v;
        }

        if ($erros) {
            $this->json(['ok' => false, 'erros' => $erros], 422);
        }
        return $dados;
    }
}
