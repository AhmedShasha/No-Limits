<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class UniqueJsonRule implements ValidationRule
{
    private $table;
    private $column;
    private $ignore = null;

    public function __construct($table, $column, $ignore = null)
    {
        $this->table = $table;
        $this->column = $column;
        $this->ignore = $ignore;
    }


    public function validate(string $attribute, mixed $value, Closure $fail):void
    {
        $query = DB::table($this->table)->where(str_replace('.', '->', $attribute), $value);
        if ($this->ignore)
            $query->where('id', '<>', $this->ignore);

        if ($query->exists())
            $fail(__('validation.unique'));
    }
}
