<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DataTableComponent extends Component
{

    public $hasForceDelete;
    public $hasRestore;
    public $hasTrash;
    public $hasMultiDelete;
    public $multiDeleteRouteName;
    public $trashRouteName;
    public $restoreRouteName;
    public $deleteButtonClass;
    public $ordering;
    public $hasLanguage;
    public $languages;
    public $searching;
    public $sortedColumns;
    public $hasExport;
    public $exportOptions;
    public $exportTypes;
    public $paging;
    public $showNEntries;
    public $perPage;
    public $pagingOptions;
    public $paginationItems;
    public $customSearch;
    public $classList;

    /**
     * DataTableComponent constructor.
     * @param bool $hasForceDelete
     * @param bool $hasTrash
     * @param bool $hasRestore
     * @param bool $hasMultiDelete
     * @param string $deleteButtonClass
     * @param null $multiDeleteRouteName
     * @param null $trashRouteName
     * @param null $restoreRouteName
     * @param bool $searching
     * @param array $sortedColumns
     * @param bool $ordering
     * @param bool $hasLanguage
     * @param array $languages
     * @param bool $hasExport
     * @param array $exportOptions
     * @param array $exportTypes
     * @param int $perPage
     * @param bool $paging
     * @param array $pagingOptions
     * @param bool $customSearch
     * @param bool $showNEntries
     * @param array $classList
     */
    public function __construct(
        $hasForceDelete = false, $hasTrash = false, $hasRestore = false, $hasMultiDelete = false, $deleteButtonClass = 'btn-danger', $multiDeleteRouteName = null, $trashRouteName = null, $restoreRouteName = null,
        $searching = true,  $sortedColumns = [], $ordering = false, $hasLanguage = false, $languages = [], $paginationItems = null,
        $hasExport = false, $exportOptions = [], $exportTypes = ['print', 'csv', 'excel', 'pdf', 'copy'], $customSearch = false,
        $perPage = 10, $paging = true, $pagingOptions = [ [5, 10, 25, 50, -1], [5, 10, 25, 50, 'All'] ], $showNEntries = true, $classList = [])
    {
        $this->hasForceDelete       = $hasForceDelete;
        $this->hasRestore           = $hasRestore;
        $this->hasTrash             = $hasTrash;
        $this->hasMultiDelete       = $hasMultiDelete;
        $this->multiDeleteRouteName = $multiDeleteRouteName;
        $this->trashRouteName       = $trashRouteName;
        $this->restoreRouteName     = $restoreRouteName;
        $this->deleteButtonClass    = $deleteButtonClass;
        $this->ordering             = $ordering;
        $this->searching            = $searching;
        $this->sortedColumns        = $sortedColumns;
        $this->hasExport            = $hasExport;
        $this->exportOptions        = $exportOptions;
        $this->exportTypes          = $exportTypes;
        $this->pagingOptions        = $pagingOptions;
        $this->paging               = $paging;
        $this->perPage              = $perPage;
        $this->hasLanguage          = $hasLanguage;
        $this->languages            = $languages;
        $this->paginationItems      = $paginationItems;
        $this->customSearch         = $customSearch;
        $this->showNEntries         = $showNEntries;
        $this->classList            = $classList;

        $this->disablePreparedFeatures();
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.data-table-component');
    }


    private function disablePreparedFeatures()
    {
        if (in_array('export', stop_dt()))
            $this->hasExport = false;
        if (in_array('trash', stop_dt()))
            $this->hasTrash = false;
        if (in_array('multi_restore', stop_dt()))
            $this->hasRestore = false;
        if (in_array('multi_delete', stop_dt()))
            $this->hasMultiDelete = false;
        if (in_array('multi_force_delete', stop_dt()))
            $this->hasForceDelete = false;

    }
}
