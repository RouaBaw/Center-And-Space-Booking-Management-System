<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function success(
        string $route,
        string $message,
        array $parameters = []
    )
    {
        return redirect()
            ->route($route, $parameters)
            ->with('success', $message);
    }
}
