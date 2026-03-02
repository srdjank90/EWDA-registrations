<?php

namespace App\Exports;

use App\Models\Registration;
use App\Models\RegistrationFee;
use App\Models\RegistrationSection;
use App\Models\RegistrationSectionField;
use App\Models\PaymentMethod;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RegistrationsExport implements FromQuery, WithHeadings, ShouldAutoSize, WithMapping
{
    public const OPTION_KEY = 'registrations_export_columns_setup';

    protected $filters;
    protected $columns;
    private array $columnsByKey = [];
    private ?array $fieldDefinitionsByName = null;
    private ?array $registrationFeesById = null;
    private ?array $paymentMethodsById = null;

    public function __construct(array $filters, ?array $columns = null)
    {
        $this->filters = $filters;
        $this->columns = $columns ?: self::getSelectedColumnsForExport();
        foreach ($this->columns as $column) {
            $key = (string) ($column['key'] ?? '');
            if ($key !== '') {
                $this->columnsByKey[$key] = $column;
            }
        }
    }

    public function query()
    {
        $query = Registration::query()->with(['fields', 'paymentMethod']);

        // Apply filters as in your index method
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['date_from']) && !empty($this->filters['date_to'])) {
            $query->whereBetween('created_at', [$this->filters['date_from'] . ' 00:00:00', $this->filters['date_to'] . ' 23:59:59']);
        }
        if (!empty($this->filters['paid_from']) && !empty($this->filters['paid_to'])) {
            $query->whereBetween('paid_at', [$this->filters['paid_from'] . ' 00:00:00', $this->filters['paid_to'] . ' 23:59:59']);
        }

        if (!empty($this->filters['search'])) {
            $searchTerm = $this->filters['search'];
            $query->where(function ($query) use ($searchTerm) {
                $query->orWhere('key', 'like', '%' . $searchTerm . '%')
                    ->orWhereHas('fields', function ($subQuery) use ($searchTerm) {
                        $subQuery->where('value', 'like', '%' . $searchTerm . '%');
                    });
            });
        }

        return $query->orderByDesc('created_at');
    }

    public function headings(): array
    {
        return array_values(array_map(
            fn(array $column) => $column['label'],
            $this->columns
        ));
    }

    public function map($registration): array
    {
        $dynamicAttributes = $registration->getDynamicAttributes();

        $row = [];
        foreach ($this->columns as $column) {
            $key = $column['key'];
            $row[] = $this->resolveColumnValue($registration, $dynamicAttributes, $key);
        }

        return $row;
    }

    public static function getColumnsForSetup(): array
    {
        return self::normalizeConfiguredColumns(self::readConfiguredColumnsOption());
    }

    public static function getSelectedColumnsForExport(): array
    {
        $configured = self::normalizeConfiguredColumns(self::readConfiguredColumnsOption());
        $selected = array_values(array_filter($configured, fn(array $column) => $column['selected']));

        // Hardcoded fallback now follows the form setup order and includes all available form fields.
        if (empty($selected)) {
            return array_values(array_filter(
                self::buildDefaultColumns(),
                fn(array $column) => $column['selected']
            ));
        }

        return $selected;
    }

    private static function getAvailableColumns(): array
    {
        $columns = [];
        $position = 1;
        foreach (self::getSystemColumns() as $systemColumn) {
            $systemColumn['position'] = $position++;
            $columns[] = $systemColumn;
        }

        $sections = RegistrationSection::query()
            ->with(['fields' => fn($query) => $query->orderBy('position', 'asc')])
            ->orderBy('position', 'asc')
            ->get();

        foreach ($sections as $section) {
            foreach ($section->fields as $field) {
                if ($field->input_type === 'placeholder') {
                    continue;
                }

                $columns[] = [
                    'key' => $field->name,
                    'label' => $field->label ?: Str::headline(str_replace('_', ' ', $field->name)),
                    'section' => $section->name,
                    'input_type' => $field->input_type,
                    'selected' => true,
                    'position' => $position++,
                ];
            }
        }

        return $columns;
    }

    private static function buildDefaultColumns(): array
    {
        return self::getAvailableColumns();
    }

    private static function getSystemColumns(): array
    {
        return [
            ['key' => '__sys_id', 'label' => 'Registration ID', 'section' => 'System', 'input_type' => 'system', 'selected' => false],
            ['key' => '__sys_key', 'label' => 'Registration Key', 'section' => 'System', 'input_type' => 'system', 'selected' => false],
            ['key' => '__sys_status', 'label' => 'Status', 'section' => 'System', 'input_type' => 'system', 'selected' => false],
            ['key' => '__sys_created_at', 'label' => 'Created At', 'section' => 'System', 'input_type' => 'system', 'selected' => false],
            ['key' => '__sys_paid_at', 'label' => 'Paid At', 'section' => 'System', 'input_type' => 'system', 'selected' => false],
            ['key' => '__sys_payment_method_type', 'label' => 'Payment Method Type', 'section' => 'System', 'input_type' => 'system', 'selected' => false],
            ['key' => '__sys_payment_text', 'label' => 'Payment Text', 'section' => 'System', 'input_type' => 'system', 'selected' => false],
            ['key' => '__sys_price_eur', 'label' => 'Price EUR', 'section' => 'System', 'input_type' => 'system', 'selected' => false],
            ['key' => '__sys_price_rsd', 'label' => 'Price RSD', 'section' => 'System', 'input_type' => 'system', 'selected' => false],
        ];
    }

    private static function readConfiguredColumnsOption(): ?array
    {
        $raw = get_option(self::OPTION_KEY);
        if (!is_array($raw) || !isset($raw['columns']) || !is_array($raw['columns'])) {
            return null;
        }

        return $raw['columns'];
    }

    private static function normalizeConfiguredColumns(?array $configuredColumns): array
    {
        $available = self::getAvailableColumns();
        if (empty($available)) {
            return [];
        }

        if (!$configuredColumns) {
            return $available;
        }

        $availableByKey = [];
        foreach ($available as $column) {
            $availableByKey[$column['key']] = $column;
        }

        $normalized = [];
        foreach ($configuredColumns as $index => $configuredColumn) {
            if (!is_array($configuredColumn)) {
                continue;
            }

            $key = (string) ($configuredColumn['key'] ?? '');
            if ($key === '' || !isset($availableByKey[$key])) {
                continue;
            }

            $baseColumn = $availableByKey[$key];
            $normalized[] = [
                'key' => $key,
                'label' => $baseColumn['label'],
                'section' => $baseColumn['section'],
                'input_type' => $baseColumn['input_type'] ?? null,
                'selected' => isset($configuredColumn['selected']) ? (bool) $configuredColumn['selected'] : true,
                'position' => isset($configuredColumn['position']) ? (int) $configuredColumn['position'] : ($index + 1),
            ];

            unset($availableByKey[$key]);
        }

        foreach ($available as $availableColumn) {
            if (!isset($availableByKey[$availableColumn['key']])) {
                continue;
            }

            $normalized[] = [
                'key' => $availableColumn['key'],
                'label' => $availableColumn['label'],
                'section' => $availableColumn['section'],
                'input_type' => $availableColumn['input_type'] ?? null,
                'selected' => false,
                'position' => count($normalized) + 1,
            ];
        }

        usort($normalized, fn(array $a, array $b) => $a['position'] <=> $b['position']);

        foreach ($normalized as $index => &$column) {
            $column['position'] = $index + 1;
        }

        return $normalized;
    }

    private function resolveColumnValue(Registration $registration, array $dynamicAttributes, string $key): string
    {
        if (str_starts_with($key, '__sys_')) {
            return match ($key) {
                '__sys_id' => (string) $registration->id,
                '__sys_key' => (string) ($registration->key ?? ''),
                '__sys_status' => (string) ($registration->status ?? ''),
                '__sys_created_at' => (string) ($registration->created_at ?? ''),
                '__sys_paid_at' => (string) ($registration->paid_at ?? ''),
                '__sys_payment_method_type' => (string) ($registration->payment_method_type ?? ''),
                '__sys_payment_text' => (string) ($registration->payment_text ?? ''),
                '__sys_price_eur' => (string) ($registration->formatted_price ?? ''),
                '__sys_price_rsd' => (string) ($registration->formatted_price_rsd ?? ''),
                default => '',
            };
        }

        if ($key === 'payment_method_id') {
            return $this->resolvePaymentMethodLabel($registration);
        }

        $rawValue = (string) ($dynamicAttributes[$key] ?? '');
        if ($rawValue === '') {
            if ($key === 'registration_fee_id') {
                return '';
            }
            return '';
        }

        if ($key === 'registration_fee_id') {
            return $this->resolveRegistrationFeeName($rawValue);
        }

        $column = $this->columnsByKey[$key] ?? null;
        if (($column['input_type'] ?? null) === 'activities') {
            return $this->formatActivitiesForExport($key, $rawValue);
        }

        return $rawValue;
    }

    private function formatActivitiesForExport(string $fieldName, string $rawValue): string
    {
        $field = $this->getFieldDefinitionByName($fieldName);
        if (!$field) {
            return $rawValue;
        }

        $labels = $this->extractActivityLabels($field, $rawValue);
        if (empty($labels)) {
            return '';
        }

        return implode("\n", $labels);
    }

    private function getFieldDefinitionByName(string $fieldName): ?RegistrationSectionField
    {
        if ($this->fieldDefinitionsByName === null) {
            $this->fieldDefinitionsByName = RegistrationSectionField::query()
                ->get()
                ->keyBy('name')
                ->all();
        }

        return $this->fieldDefinitionsByName[$fieldName] ?? null;
    }

    private function extractActivityLabels(RegistrationSectionField $field, string $rawValue): array
    {
        $rawValue = trim($rawValue);
        if ($rawValue === '') {
            return [];
        }

        $optionMap = [];
        $optionLabelContainsMap = [];
        $matrixOptions = registration_activity_options_matrix($field);
        if ($matrixOptions) {
            foreach ($matrixOptions['items'] as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $value = trim((string) ($item['value'] ?? ''));
                if ($value === '') {
                    continue;
                }

                $shortLabelRaw = trim(strip_tags((string) ($item['short_desc'] ?? $item['short_label'] ?? '')));
                $fullLabelRaw = trim(strip_tags((string) ($item['label'] ?? $value)));
                $preferredLabelRaw = $shortLabelRaw !== '' ? $shortLabelRaw : $fullLabelRaw;
                if ($preferredLabelRaw === '') {
                    $preferredLabelRaw = $value;
                }

                $preferredLabel = $this->normalizeActivityText($preferredLabelRaw);
                if ($preferredLabel === '') {
                    $preferredLabel = $preferredLabelRaw;
                }

                $fullLabel = $this->normalizeActivityText($fullLabelRaw);
                $normalizedValue = $this->normalizeActivityText($value);

                $optionMap[$value] = $preferredLabel;
                if ($normalizedValue !== '') {
                    $optionMap[$normalizedValue] = $preferredLabel;
                }
                if ($fullLabel !== '') {
                    $optionMap[$fullLabel] = $preferredLabel;
                    $optionLabelContainsMap[$fullLabel] = $preferredLabel;
                }
            }
        }

        $normalizedRawValue = $this->normalizeActivityText($rawValue);
        if (isset($optionMap[$rawValue])) {
            return [$optionMap[$rawValue]];
        }
        if ($normalizedRawValue !== '' && isset($optionMap[$normalizedRawValue])) {
            return [$optionMap[$normalizedRawValue]];
        }

        $tokens = preg_split('/[\n\|]+/', $rawValue);
        $tokens = array_values(array_filter(array_map(
            fn($item) => trim((string) $item, " \t\n\r\0\x0B\"'"),
            $tokens ?: []
        ), fn($item) => $item !== ''));

        if (count($tokens) === 1 && str_contains($tokens[0], ',')) {
            $commaParts = array_values(array_filter(array_map(
                fn($item) => trim((string) $item, " \t\n\r\0\x0B\"'"),
                explode(',', $tokens[0])
            ), fn($item) => $item !== ''));

            $allPartsAreKnownOptions = !empty($commaParts) && !empty($optionMap)
                && count(array_filter($commaParts, fn($part) => isset($optionMap[$part]))) === count($commaParts);

            if ($allPartsAreKnownOptions) {
                $tokens = $commaParts;
            }
        }

        $labels = [];
        foreach ($tokens as $token) {
            $normalizedToken = $this->normalizeActivityText($token);
            $resolved = $optionMap[$token] ?? ($normalizedToken !== '' ? ($optionMap[$normalizedToken] ?? null) : null);

            if ($resolved === null && $normalizedToken !== '' && !empty($optionLabelContainsMap)) {
                foreach ($optionLabelContainsMap as $fullLabel => $mappedShortLabel) {
                    if (mb_stripos($normalizedToken, $fullLabel, 0, 'UTF-8') !== false) {
                        $resolved = $mappedShortLabel;
                        break;
                    }
                }
            }

            if ($resolved === null) {
                $resolved = $token;
            }

            $resolved = preg_replace('/\s+/u', ' ', trim((string) $resolved));
            if (!is_string($resolved) || $resolved === '') {
                continue;
            }
            $labels[] = $resolved;
        }

        $labels = array_values(array_unique($labels));
        if (count($labels) <= 1 && !empty($optionLabelContainsMap)) {
            $matchedFromRawTextByFullLabels = $this->extractActivityLabelsFromRawTextMap($rawValue, $optionLabelContainsMap);
            if (count($matchedFromRawTextByFullLabels) > 1) {
                return $matchedFromRawTextByFullLabels;
            }
        }

        if (count($labels) <= 1 && !empty($optionMap)) {
            $matchedFromRawText = $this->extractActivityLabelsFromRawText($rawValue, array_values($optionMap));
            if (count($matchedFromRawText) > 1) {
                return $matchedFromRawText;
            }
        }

        return $labels;
    }

    private function extractActivityLabelsFromRawTextMap(string $rawText, array $labelToExportMap): array
    {
        $normalizedRawText = $this->normalizeActivityText($rawText);
        if ($normalizedRawText === '') {
            return [];
        }

        $matches = [];
        foreach ($labelToExportMap as $sourceLabel => $targetLabel) {
            $normalizedSource = $this->normalizeActivityText((string) $sourceLabel);
            $normalizedTarget = $this->normalizeActivityText((string) $targetLabel);
            if ($normalizedSource === '' || $normalizedTarget === '') {
                continue;
            }

            $position = mb_stripos($normalizedRawText, $normalizedSource, 0, 'UTF-8');
            if ($position === false) {
                continue;
            }

            $matches[] = [
                'label' => $normalizedTarget,
                'pos' => (int) $position,
                'len' => mb_strlen($normalizedSource, 'UTF-8'),
            ];
        }

        if (empty($matches)) {
            return [];
        }

        usort($matches, function ($a, $b) {
            if ($a['pos'] !== $b['pos']) {
                return $a['pos'] <=> $b['pos'];
            }

            return $b['len'] <=> $a['len'];
        });

        $orderedLabels = [];
        $lastEnd = -1;
        foreach ($matches as $match) {
            $label = (string) $match['label'];
            $start = (int) $match['pos'];
            $end = $start + (int) $match['len'];

            if ($start < $lastEnd) {
                continue;
            }

            if (!in_array($label, $orderedLabels, true)) {
                $orderedLabels[] = $label;
                $lastEnd = $end;
            }
        }

        return $orderedLabels;
    }

    private function normalizeActivityText(string $text): string
    {
        $decoded = html_entity_decode(
            html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $plainText = trim(strip_tags($decoded));
        $normalized = preg_replace('/\s+/u', ' ', $plainText);
        return is_string($normalized) ? $normalized : '';
    }

    private function extractActivityLabelsFromRawText(string $rawText, array $allLabels): array
    {
        $decodedRawText = html_entity_decode(
            html_entity_decode($rawText, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );
        $normalizedRawText = preg_replace('/\s+/u', ' ', trim($decodedRawText));
        if (!is_string($normalizedRawText) || $normalizedRawText === '') {
            return [];
        }

        $matches = [];
        foreach ($allLabels as $label) {
            $label = trim((string) $label);
            if ($label === '') {
                continue;
            }

            $decodedLabel = html_entity_decode(
                html_entity_decode($label, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            );
            $normalizedLabel = preg_replace('/\s+/u', ' ', trim($decodedLabel));
            if (!is_string($normalizedLabel) || $normalizedLabel === '') {
                continue;
            }

            $position = mb_stripos($normalizedRawText, $normalizedLabel, 0, 'UTF-8');
            if ($position === false) {
                continue;
            }

            $matches[] = [
                'label' => $decodedLabel,
                'pos' => (int) $position,
                'len' => mb_strlen($normalizedLabel, 'UTF-8'),
            ];
        }

        if (empty($matches)) {
            return [];
        }

        usort($matches, function ($a, $b) {
            if ($a['pos'] !== $b['pos']) {
                return $a['pos'] <=> $b['pos'];
            }

            return $b['len'] <=> $a['len'];
        });

        $orderedLabels = [];
        $lastEnd = -1;
        foreach ($matches as $match) {
            $label = $match['label'];
            $start = (int) $match['pos'];
            $end = $start + (int) $match['len'];

            if ($start < $lastEnd) {
                continue;
            }

            if (!in_array($label, $orderedLabels, true)) {
                $orderedLabels[] = $label;
                $lastEnd = $end;
            }
        }

        return $orderedLabels;
    }

    private function resolveRegistrationFeeName(string $rawFeeId): string
    {
        $feeId = (int) trim($rawFeeId);
        if ($feeId <= 0) {
            return $rawFeeId;
        }

        if ($this->registrationFeesById === null) {
            $this->registrationFeesById = RegistrationFee::query()
                ->get(['id', 'name'])
                ->pluck('name', 'id')
                ->toArray();
        }

        return (string) ($this->registrationFeesById[$feeId] ?? $rawFeeId);
    }

    private function resolvePaymentMethodLabel(Registration $registration): string
    {
        if ($registration->paymentMethod) {
            return (string) $registration->paymentMethod->name;
        }

        $paymentMethodId = (int) ($registration->payment_method_id ?? 0);
        if ($paymentMethodId <= 0) {
            return '';
        }

        if ($this->paymentMethodsById === null) {
            $this->paymentMethodsById = PaymentMethod::query()
                ->get(['id', 'name'])
                ->pluck('name', 'id')
                ->toArray();
        }

        return (string) ($this->paymentMethodsById[$paymentMethodId] ?? $paymentMethodId);
    }

}
