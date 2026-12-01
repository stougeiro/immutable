[English](README.md) | [Português](README.pt.md)

![PHP](https://img.shields.io/badge/PHP-%20^8.3-777BB4)
![PHPStan-Level](https://img.shields.io/badge/PHPStan-Level%209-224488)
![Pest-php](https://img.shields.io/badge/Tests-Passed-019733)
![License](https://img.shields.io/badge/License-MIT-777)

# Immutable

Immutable é uma estrutura de dados para PHP que garante imutabilidade profunda
em arrays, escalares e enums. Oferece uma forma previsível, segura e expressiva
de representar dados estruturados, sem permitir mutação acidental, criação
dinâmica de propriedades ou inconsistências silenciosas de tipo. Todo valor
dentro de uma instância `Immutable` é normalizado recursivamente: arrays
associativos viram objetos imutáveis, arrays indexados viram listas imutáveis e
escalares permanecem intactos. Valores que a biblioteca não consegue garantir
como imutáveis — objetos comuns, resources e closures — são **rejeitados**, para
que a garantia permaneça absoluta. Assim, a estrutura que você cria é a
estrutura que fica — permanentemente.

A filosofia central é eliminar uma classe inteira de bugs causados por mudanças
de estado não intencionais. Em arrays e objetos comuns do PHP, qualquer parte da
estrutura pode ser modificada a qualquer momento, muitas vezes longe de onde o
dado nasceu. O Immutable impede isso ao garantir que, uma vez criada, a forma e
os valores não podem ser alterados — nem direta, nem indiretamente, nem por
referências aninhadas.

## ✨ Recursos

- **Imutabilidade profunda**  
  Todo array, lista, escalar e enum aninhado é envolvido e protegido
  recursivamente. Tentativas de modificar, remover ou sobrescrever qualquer
  propriedade ou índice geram exceções explícitas. Criação dinâmica de
  propriedades, permitida no PHP nativo, é proibida.

- **Domínio bem definido**  
  Apenas escalares, `null`, arrays e enums são aceitos. Objetos comuns,
  resources e closures são rejeitados com exceção clara, porque sua imutabilidade
  não pode ser garantida. Isso mantém a promessa absoluta e auditável.

- **Semântica estrutural rígida**  
  `Immutable` distingue arrays associativos (objetos) de arrays indexados
  (listas). A distinção é preservada em toda a estrutura. Acessar um objeto como
  lista ou uma lista como objeto lança exceção de acesso.

- **Acesso encadeado seguro (`isset`)**  
  Propriedades inexistentes retornam `null`, permitindo cadeias de `isset()`
  seguras e previsíveis, sem erros fatais.

- **Erros nativos do PHP para acesso direto inválido**  
  O Immutable não intercepta chamadas de método inválidas em valores que não são
  objetos; o sistema de erros nativo do PHP cuida disso.

- **Erros explícitos**  
  Operações inválidas — chamar métodos em itens não-objeto, acessar propriedades
  inexistentes ou tentar mutar — geram exceções claras e intencionais.

- **Conversão de volta para arrays nativos**  
  `toArray()` reconstrói um array nativo equivalente a partir dos dados imutáveis.
  Como arrays PHP são tipos de valor, isso efetivamente entrega uma cópia
  profunda: modificar o array retornado não afeta a instância imutável.

- **Sem coerção silenciosa de tipo**  
  O Immutable nunca converte listas em objetos nem objetos em listas. Acessar de
  forma cruzada lança exceção.

---

## 🧱 Valores suportados

| Valor | Aceito | Observações |
|---|---|---|
| escalar, `null` | sim | Copiados por valor. |
| array | sim | Associativo → objeto imutável; lista → lista imutável; arrays aninhados envolvidos recursivamente. |
| enum (`UnitEnum`) | sim | Imutável por garantia da linguagem. |
| objeto comum / resource / closure | **não** | `ImmutableException` com o caminho ofensivo. |

Uma **lista** é definida estritamente por `array_is_list()` (chaves `0..n-1`).
Arrays com chaves inteiras não sequenciais são rejeitados — chame
`array_values()` antes para normalizar uma lista. Arrays com chaves mistas
(inteiras e string) também são rejeitados. Há um limite de profundidade para
interromper arrays circulares.

### Presença: `has()` vs `isset()`

```php
$data = Immutable::fromArray(['name' => null]);

$data->has('name');      // true  – a chave existe, o valor é null
$data->has('missing');   // false – a chave está ausente
isset($data->name);      // false – semântica nativa de isset
```

`has()` usa `array_key_exists` e distingue `null` de ausente. `isset()` mantém a
convenção nativa do PHP (`null` → `false`).

### Clone

`clone $immutable` é permitido e seguro: gera uma instância independente com o
mesmo estado. Não há estado mutável compartilhado para vazar.

### Serialização

Serialização **não é suportada** intencionalmente: `serialize()` e
`unserialize()` lançam `ImmutableAccessException`. Isso impede que a
desserialização burle o construtor e injete valores fora do domínio suportado.

---

## 📦 Instalação

Instale via Composer:

```bash
composer require stougeiro/structure-immutable
```

## 🚀 Exemplos de uso

### Acesso a objeto imutável

```php
$data = Immutable::fromArray([
    'user' => [
        'name' => 'Sidney',
        'email' => 'sidney@example.com',
    ],
]);

echo $data->user->name; // "Sidney"
echo $data->user->email; // "sidney@example.com"
```

### Acesso a lista imutável

```php
$data = Immutable::fromArray([
    'roles' => ['admin', 'editor', 'viewer'],
]);

echo $data->roles[0]; // "admin"
echo $data->roles[1]; // "editor"
echo $data->roles[2]; // "viewer"
```

### Conversão profunda de volta para arrays nativos

```php
$data = Immutable::fromArray([
    'user' => [
        'name' => 'Sidney',
        'roles' => ['admin', 'editor'],
    ],
]);

$array = $data->user->toArray();

print_r($array); /*
[
    'name' => 'Sidney',
    'roles' => ['admin', 'editor'],
] */
```

### Immutable como wrapper de resposta de API (REST)

```php
$response = [
    'user' => [
        'id' => 10,
        'name' => 'Sidney',
        'roles' => ['admin', 'editor'],
        'addresses' => [
            [
                'type' => 'home',
                'street' => 'Rua das Flores, 123',
                'city' => 'São Paulo',
                'zip' => '01000-000',
            ],
            [
                'type' => 'work',
                'street' => 'Av. Central, 456',
                'city' => 'Rio de Janeiro',
                'zip' => '20000-000',
            ],
        ],
    ],
];

$data = Immutable::fromArray($response);

// Acesso seguro
echo $data->user->name; // "Sidney"
echo $data->user->addresses[1]->city; // "Rio de Janeiro"

// Converte de volta para array na saída
return json_encode($data->toArray());
```

### Immutable dentro de um DTO

```php
class UserDTO
{
    public function __construct(
        public Immutable $data
    ) {}
}

$userDto = new UserDTO(
    Immutable::fromArray([
        'user' => [
            'name' => 'Sidney',
            'roles' => ['admin', 'editor'],
        ],
    ])
);

echo $userDto->data->user->roles[0]; // "admin"
```

### Normalização de dados externos (microsserviços/integrações)

```php
function fetchUserFromService(): Immutable
{
    $payload = externalService()->get('/user/10');

    return Immutable::fromArray($payload);
}

$data = fetchUserFromService();

$city = $data->user->addresses[0]->city; // "São Paulo"

if (isset($data->user->addresses[1]->zip)) {
    // zip existe
}
```

## 🔌 Integração simples

O Immutable foi desenhado para se encaixar naturalmente em qualquer arquitetura
PHP — de scripts pequenos a frameworks completos — sem adaptadores, service
providers ou configuração especial. Como se comporta como uma camada de dados
somente-leitura, integra-se bem a DTOs, respostas de API, camadas de serviço e
lógica de domínio.

Para tipos de retorno previsíveis, há a `ImmutableInterface`, permitindo
type-hint de estruturas imutáveis em toda a aplicação. Também há o factory
`Immutable::fromArray()` e o helper global `immutable()`. O construtor é interno;
crie instâncias via `fromArray()` ou `immutable()`.

---

## 🧠 Por quê?

A natureza dinâmica do PHP facilita mutações acidentais, especialmente ao passar
arrays por várias camadas. Uma única atribuição não intencional pode corromper
estado compartilhado, quebrar suposições ou introduzir bugs difíceis de rastrear.

O Immutable resolve isso ao impor:
- previsibilidade
- consistência
- segurança
- clareza de intenção

É ideal para:
- objetos de configuração
- DTOs
- modelos de domínio
- respostas de API
- dados em cache
- value objects
- qualquer cenário em que a integridade dos dados importe

### Objetivos de design

- Impedir mutação acidental em todos os níveis
- Preservar a estrutura original exatamente como fornecida
- Oferecer acesso intuitivo a dados aninhados
- Falhar alto e claro em operações inválidas
- Manter separação estrita entre objetos e listas
- Oferecer acesso encadeado ergonômico sem sacrificar segurança
- Evitar comportamentos mágicos que escondem erros ou distorcem semântica

---

## 🤝 Contribuições

Contribuições são bem-vindas.
Sinta-se à vontade para abrir issues ou enviar pull requests.

<br>

[<img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" width="170"/>](https://www.buymeacoffee.com/stougeiro)
