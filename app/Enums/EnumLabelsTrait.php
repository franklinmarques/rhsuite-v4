<?php

namespace App\Enums;

use ReflectionEnum;

trait EnumLabelsTrait
{
    public function label($gender = ''): string
    {
        return '';
    }

    public function initial($gender = ''): string
    {
        return '';
    }

    public static function dropdown(bool $large = true): array
    {
        return self::labels('', [null => $large ? 'selecione...' : '...']);
    }

    public static function search(?string $gender = null): array
    {
        return self::labels($gender, [null => $gender == 'F' ? 'Todas' : 'Todos']);
    }

    public static function filter($enums, ?string $gender = null): array
    {
        $data = [null => $gender == 'F' ? 'Todas' : 'Todos'];
        $labels = array_intersect_key(self::enums(), array_flip($enums));
        return $data + array_combine($labels, $labels);
    }

    public static function labels($gender = '', array $data = []): array
    {
        foreach (self::cases() as $enum) {
            $data[$enum->value] = $enum->label($gender) ?: $enum->value;
        }
        return $data;
    }

    public static function initials($gender = '', array $data = []): array
    {
        foreach (self::cases() as $enum) {
            $data[$enum->value] = $enum->initial($gender) ?: $enum->value;
        }
        return $data;
    }

    public static function enums(): array
    {
        $data = [];
        foreach (self::cases() as $enum) {
            $label = $enum->label();
            $data[$label] = $label;
        }
        return $data;
    }

    public static function tryLabel($label): ?static
    {
        foreach (self::cases() as $enum) {
            if ($enum->label() === $label) {
                return $enum;
            }
        }
        return null;
    }

    public static function dbCase(string $field, string $alias = '', bool $asInitial = false): string
    {
        $rEnum = new ReflectionEnum(static::class);
        $rBackingTypeIsInt = (string)$rEnum->getBackingType() === 'int';
        $cases = ['CASE ' . str_replace('.', "`.`", "`$field`")];
        foreach (self::cases() as $enum) {
            $value = $rBackingTypeIsInt ? $enum->value : "'$enum->value'";
            $label = is_numeric($label = $asInitial ? $enum->initial() : $enum->label()) ? $label : "'$label'";
            $cases[] = "WHEN $value THEN $label";
        }
        $field = str_contains($field, '.') ? substr(strrchr($field, '.'), 1) : $field;
        $cases[] = 'ELSE NULL END AS `' . (strlen($alias) > 0 ? $alias : $field) . '`';
        return implode(' ', $cases);
    }
}
