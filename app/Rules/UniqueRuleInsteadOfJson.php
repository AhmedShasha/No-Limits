<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class UniqueRuleInsteadOfJson implements ValidationRule
{
    /**
     * @param string $table
     * @param string $column
     * @param int|null $id
     * @param array $where
     */
    public function __construct(
        private readonly string $table,
        private readonly string $column,
        private readonly int|null $id = null,
        private readonly array $where = [],
    ){}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = DB::table($this->table)->select('id', $this->column);

        if (!empty($this->where))
            $query->where($this->where);

        if (!is_null($this->id))
            $query->where('id', '<>', $this->id);

        $rows = $query->get();

        $key = str_replace("$this->column.", "", $attribute);
        $existed = false;

        foreach ($rows as $row){
            if ($existed) break;
            $items = json_decode(optional($row)->{$this->column}, true);
            $existed = isset($items[$key]) && $value === $items[$key];
        }
        if ($existed)
            $fail(__('validation.unique'));
    }
}
