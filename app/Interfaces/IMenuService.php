<?php

namespace App\Interfaces;

interface IMenuService
{
    public function getAllMenus(): object;
    public function createMenu(array $data): void;

    public function updateMenu(int $id, array $data): void;

    public function deleteMenu(int $id): void;
    public function changeMenuStatus(int $id): void;
    public function findMenuById(int $id);

}
