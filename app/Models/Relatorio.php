<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Relatorio extends Model
{
    protected $table = 'checklist';

    public $timestamps = false;

    /**
     * Total de checklists gravados no banco de dados.
     */
    public static function totalSolicitacoes(): int
    {
        return static::query()->count();
    }

    /**
     * Total de pacientes de um determinado sexo.
     */
    public static function totalPacientesPorSexo(string $sexo): int
    {
        return static::query()
            ->whereRaw('LOWER(TRIM(sexo)) = ?', [mb_strtolower(trim($sexo))])
            ->count();
    }

    /**
     * Total de pacientes adolescentes (maiores de 12 e menores de 18 anos).
     */
    public static function totalPacientesAdolescentes(): int
    {
        return static::query()
            ->whereRaw('CAST(idade AS SIGNED) > ? AND CAST(idade AS SIGNED) < ?', [12, 18])
            ->count();
    }

    /**
     * Total de pacientes crianças (menores de 13 anos).
     */
    public static function totalPacientesCriancas(): int
    {
        return static::query()
            ->whereRaw('CAST(idade AS SIGNED) < ?', [13])
            ->count();
    }

    /**
     * Total de pacientes adultos (18 a 59 anos).
     */
    public static function totalPacientesAdultos(): int
    {
        return static::query()
            ->whereRaw('CAST(idade AS SIGNED) >= ? AND CAST(idade AS SIGNED) < ?', [18, 60])
            ->count();
    }

    /**
     * Total de pacientes idosos (60 anos ou mais).
     */
    public static function totalPacientesIdosos(): int
    {
        return static::query()
            ->whereRaw('CAST(idade AS SIGNED) >= ?', [60])
            ->count();
    }

    /**
     * Total de pacientes acima do peso (IMC igual ou superior a 25).
     */
    public static function totalPacientesAcimaDoPeso(): int
    {
        $total = 0;

        static::query()->select('id', 'peso', 'altura')->chunkById(500, function ($registros) use (&$total) {
            foreach ($registros as $registro) {
                $peso = self::converterPeso($registro->peso);

                if ($peso === null) {
                    continue;
                }

                $altura = self::converterAltura($registro->altura);

                if ($altura === null) {
                    continue;
                }

                $imc = $peso / ($altura * $altura);

                if ($imc >= 25) {
                    $total++;
                }
            }
        });

        return $total;
    }

    /**
     * Converte o peso informado (kg, g ou texto) para quilogramas.
     */
    private static function converterPeso($valor): ?float
    {
        if ($valor === null) {
            return null;
        }

        $texto = mb_strtolower(trim((string) $valor));
        $emGramas = (bool) preg_match('/\d\s*g(?:\b|$)/', $texto) && !str_contains($texto, 'kg');
        $texto = str_replace(['kg', 'kgs', 'quilos', 'quilo', 'gramas', 'grama'], '', $texto);
        $texto = str_replace(',', '.', $texto);

        if (!preg_match('/\d+(?:\.\d+)?/', $texto, $partes)) {
            return null;
        }

        $peso = (float) $partes[0];

        if ($emGramas || $peso > 500) {
            if ($emGramas && preg_match('/\d{1,3}\.\d{3}/', $texto)) {
                $peso = (float) str_replace('.', '', $texto);
            }

            $peso /= 1000;
        }

        return ($peso > 0 && $peso < 500) ? $peso : null;
    }

    /**
     * Converte a altura informada (m, cm ou texto) para metros.
     */
    private static function converterAltura($valor): ?float
    {
        if ($valor === null) {
            return null;
        }

        $texto = mb_strtolower(trim((string) $valor));
        $emCentimetros = str_contains($texto, 'cm');
        $texto = str_replace(['cm', 'metros', 'metro', 'm'], '', $texto);
        $texto = str_replace(',', '.', $texto);

        if (!preg_match('/\d+(?:\.\d+)?/', $texto, $partes)) {
            return null;
        }

        $altura = (float) $partes[0];

        if (!$emCentimetros && $altura <= 3) {
            $altura *= 100;
        }

        return ($altura >= 30 && $altura <= 250) ? $altura / 100 : null;
    }

    /**
     * Total de pacientes gestantes.
     */
    public static function totalPacientesGestantes(): int
    {
        return static::query()
            ->whereRaw('LOWER(TRIM(gestante)) = ?', ['sim'])
            ->count();
    }

    /**
     * Total de pacientes que tomaram a vacina da Covid-19.
     */
    public static function totalPacientesVacinadosCovid(): int
    {
        $total = 0;

        static::query()->select('id', 'vacina')->chunkById(500, function ($registros) use (&$total) {
            foreach ($registros as $registro) {
                if (self::tomouVacinaCovid($registro->vacina)) {
                    $total++;
                }
            }
        });

        return $total;
    }

    /**
     * Interpreta o texto gravado na coluna vacina.
     */
    private static function tomouVacinaCovid($valor): bool
    {
        if ($valor === null) {
            return false;
        }

        $texto = mb_strtolower(trim((string) $valor));

        if ($texto === '') {
            return false;
        }

        $negativos = [
            'não', 'nao', 'nega', 'negativo', 'neg', 'sem ', 'desconhec',
            'ignorado', 'ignorada', 'nada consta', 'n/a', 'ndn', 'n.d.n',
        ];

        foreach ($negativos as $negativo) {
            if (str_contains($texto, $negativo)) {
                return false;
            }
        }

        if (str_starts_with($texto, 'sem') || str_starts_with($texto, 'n')) {
            return false;
        }

        if (str_contains($texto, 'sim') || str_contains($texto, 'dose') || str_contains($texto, 'doses')) {
            return true;
        }

        $positivos = [
            'vacinad', 'vacinação completa', 'vacinacao completa', 'esquema completo',
            'em dia', 'realizada', 'tomou', 'completa', 'pfizer', 'butantan',
            'coronavac', 'astrazeneca', 'janssen', 'moderna', 'sinovac', 'sputnik', 'covaxin',
        ];

        foreach ($positivos as $positivo) {
            if (str_contains($texto, $positivo)) {
                return true;
            }
        }

        return (bool) preg_match('/\d+\s*(dose|doses|vacina|vacinas)/', $texto);
    }

    /**
     * Total de pacientes por classificação de risco do transporte.
     */
    public static function totalPacientesPorRisco(string $risco): int
    {
        $risco = mb_strtolower(trim($risco));

        $variacoes = match ($risco) {
            'baixo' => ['baixo'],
            'medio' => ['medio', 'médio'],
            'alto' => ['alto'],
            default => [$risco],
        };

        $placeholders = implode(', ', array_fill(0, count($variacoes), '?'));

        return static::query()
            ->whereRaw("LOWER(TRIM(risco)) IN ($placeholders)", $variacoes)
            ->count();
    }

    /**
     * Total de pacientes com Disfunção Renal Aguda.
     */
    public static function totalPacientesDisfuncaoRenalAguda(): int
    {
        return static::query()
            ->whereRaw('LOWER(TRIM(aguda)) = ?', ['sim'])
            ->count();
    }

    /**
     * Resumo geral usado na tela de relatório.
     */
    public static function resumo(): array
    {
        return [
            'total' => static::totalSolicitacoes(),
            'homens' => static::totalPacientesPorSexo('masculino'),
            'mulheres' => static::totalPacientesPorSexo('feminino'),
            'gestantes' => static::totalPacientesGestantes(),
            'criancas' => static::totalPacientesCriancas(),
            'adolescentes' => static::totalPacientesAdolescentes(),
            'adultos' => static::totalPacientesAdultos(),
            'idosos' => static::totalPacientesIdosos(),
            'acima_do_peso' => static::totalPacientesAcimaDoPeso(),
            'vacinados_covid' => static::totalPacientesVacinadosCovid(),
            'disfuncao_renal_aguda' => static::totalPacientesDisfuncaoRenalAguda(),
            'risco_baixo' => static::totalPacientesPorRisco('baixo'),
            'risco_medio' => static::totalPacientesPorRisco('medio'),
            'risco_alto' => static::totalPacientesPorRisco('alto'),
        ];
    }
}
