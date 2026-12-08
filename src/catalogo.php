<?php
declare(strict_types=1);

/**
 * Catálogo das conversões.
 * Para categorias do tipo "fator", cada unidade tem um fator em relação à unidade base:
 *   resultado = valor * fator_origem / fator_destino
 * Temperatura e moeda têm regras próprias (ver Conversor.php).
 * Mais tarde este catálogo pode migrar para as tabelas categorias/unidades do banco.
 */

function u(string $nome, string $simbolo, ?float $fator = null): array
{
    return ['nome' => $nome, 'simbolo' => $simbolo, 'fator' => $fator];
}

function catalogo(): array
{
    return [
        'temperatura' => [
            'nome' => 'Temperatura', 'grupo' => 'Calor', 'tipo' => 'temperatura',
            'descricao' => 'Converta entre Celsius, Fahrenheit e Kelvin.',
            'unidades' => ['c' => u('Celsius', '°C'), 'f' => u('Fahrenheit', '°F'), 'k' => u('Kelvin', 'K')],
        ],
        'energia' => [
            'nome' => 'Energia', 'grupo' => 'Calor', 'tipo' => 'fator',
            'descricao' => 'Joules, calorias, quilowatts-hora e mais.',
            'unidades' => [
                'j' => u('Joule', 'J', 1), 'cal' => u('Caloria', 'cal', 4.184), 'kcal' => u('Quilocaloria', 'kcal', 4184),
                'wh' => u('Watt-hora', 'Wh', 3600), 'kwh' => u('Quilowatt-hora', 'kWh', 3600000),
            ],
        ],
        'pressao' => [
            'nome' => 'Pressão', 'grupo' => 'Calor', 'tipo' => 'fator',
            'descricao' => 'Ótimo para calibrar pneus: psi, bar, atm e Pa.',
            'unidades' => [
                'pa' => u('Pascal', 'Pa', 1), 'kpa' => u('Quilopascal', 'kPa', 1000), 'bar' => u('Bar', 'bar', 100000),
                'atm' => u('Atmosfera', 'atm', 101325), 'psi' => u('Libra por pol²', 'psi', 6894.757293168),
            ],
        ],
        'tempo' => [
            'nome' => 'Tempo', 'grupo' => 'Tempo', 'tipo' => 'fator',
            'descricao' => 'De segundos a semanas.',
            'unidades' => [
                's' => u('Segundo', 's', 1), 'min' => u('Minuto', 'min', 60), 'h' => u('Hora', 'h', 3600),
                'd' => u('Dia', 'dia', 86400), 'sem' => u('Semana', 'sem', 604800),
            ],
        ],
        'velocidade' => [
            'nome' => 'Velocidade', 'grupo' => 'Tempo', 'tipo' => 'fator',
            'descricao' => 'km/h, m/s, mph e nós.',
            'unidades' => [
                'ms' => u('Metro por segundo', 'm/s', 1), 'kmh' => u('Quilômetro por hora', 'km/h', 1 / 3.6),
                'mph' => u('Milha por hora', 'mph', 0.44704), 'nos' => u('Nó', 'nó', 0.514444),
            ],
        ],
        'comprimento' => [
            'nome' => 'Comprimento', 'grupo' => 'Tamanho', 'tipo' => 'fator',
            'descricao' => 'Do milímetro à milha.',
            'unidades' => [
                'mm' => u('Milímetro', 'mm', 0.001), 'cm' => u('Centímetro', 'cm', 0.01), 'm' => u('Metro', 'm', 1),
                'km' => u('Quilômetro', 'km', 1000), 'pol' => u('Polegada', 'pol', 0.0254), 'pe' => u('Pé', 'ft', 0.3048),
                'jarda' => u('Jarda', 'yd', 0.9144), 'mi' => u('Milha', 'mi', 1609.344),
            ],
        ],
        'massa' => [
            'nome' => 'Massa', 'grupo' => 'Tamanho', 'tipo' => 'fator',
            'descricao' => 'Gramas, quilos, libras, onças e toneladas.',
            'unidades' => [
                'mg' => u('Miligrama', 'mg', 0.001), 'g' => u('Grama', 'g', 1), 'kg' => u('Quilograma', 'kg', 1000),
                't' => u('Tonelada', 't', 1000000), 'lb' => u('Libra', 'lb', 453.59237), 'oz' => u('Onça', 'oz', 28.349523125),
            ],
        ],
        'volume' => [
            'nome' => 'Volume', 'grupo' => 'Tamanho', 'tipo' => 'fator',
            'descricao' => 'Litros, mililitros, xícaras, colheres e galões.',
            'unidades' => [
                'ml' => u('Mililitro', 'ml', 0.001), 'l' => u('Litro', 'L', 1), 'm3' => u('Metro cúbico', 'm³', 1000),
                'galao' => u('Galão (EUA)', 'gal', 3.785411784), 'xicara' => u('Xícara', 'xíc', 0.24),
                'colher' => u('Colher de sopa', 'colher', 0.015),
            ],
        ],
        'area' => [
            'nome' => 'Área', 'grupo' => 'Tamanho', 'tipo' => 'fator',
            'descricao' => 'Metros quadrados, hectares e alqueires.',
            'unidades' => [
                'm2' => u('Metro quadrado', 'm²', 1), 'km2' => u('Quilômetro quadrado', 'km²', 1000000),
                'ha' => u('Hectare', 'ha', 10000), 'alqp' => u('Alqueire paulista', 'alq. SP', 24200),
                'alqm' => u('Alqueire mineiro', 'alq. MG', 48400), 'pe2' => u('Pé quadrado', 'ft²', 0.09290304),
            ],
        ],
        'angulo' => [
            'nome' => 'Ângulo', 'grupo' => 'Tamanho', 'tipo' => 'fator',
            'descricao' => 'Graus, radianos e grados.',
            'unidades' => ['grau' => u('Grau', '°', 1), 'rad' => u('Radiano', 'rad', 180 / M_PI), 'grad' => u('Grado', 'gon', 0.9)],
        ],
        'armazenamento' => [
            'nome' => 'Armazenamento', 'grupo' => 'Digital', 'tipo' => 'fator',
            'descricao' => 'Bits, bytes, KB, MB, GB e TB.',
            'unidades' => [
                'bit' => u('Bit', 'bit', 0.125), 'b' => u('Byte', 'B', 1), 'kb' => u('Kilobyte', 'KB', 1024),
                'mb' => u('Megabyte', 'MB', 1048576), 'gb' => u('Gigabyte', 'GB', 1073741824),
                'tb' => u('Terabyte', 'TB', 1099511627776),
            ],
        ],
        'moeda' => [
            'nome' => 'Moeda', 'grupo' => 'Dinheiro', 'tipo' => 'moeda',
            'descricao' => 'Câmbio atualizado: real, dólar, euro, libra e iene.',
            'unidades' => [
                'BRL' => u('Real', 'R$'), 'USD' => u('Dólar americano', 'US$'), 'EUR' => u('Euro', '€'),
                'GBP' => u('Libra esterlina', '£'), 'JPY' => u('Iene', '¥'),
            ],
        ],
    ];
}

function obter_categoria(string $slug): ?array
{
    return catalogo()[$slug] ?? null;
}

/** Lista de grupos usados nos filtros da home, sem repetição. */
function listar_grupos(): array
{
    return array_values(array_unique(array_column(catalogo(), 'grupo')));
}
