<?php


namespace App\Repositories\AdminRepository;


interface AdminRepositoryInterface
{
    public function all();
    public function show($id);
    public function store($request);
    public function update($request, $id);
    public function destroy($id);
}