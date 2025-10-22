<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorkShiftController extends Controller
{
    public function or_take()
    {
        return 'просмотр заказов текущей смены';
    }
    public function login()
    {
        return 'вы вошли';
    }
    public function logout()
    {
        return 'вы вышли';
    }
}
