<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected Validator $validator;

    public function __construct()
    {
        $this->validator = new Validator();
    }

    /**
     * Render a view inside a layout. The view receives $data as variables
     * plus $errors and $old (flashed by a previous failed validation).
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $data['errors'] = Session::getFlash('errors', []);
        $data['old'] = Session::getFlash('old', []);
        $data['success'] = Session::getFlash('success');

        $content = $this->renderView($view, $data);

        extract($data, EXTR_SKIP);
        require view_path("layouts/{$layout}");
    }

    /**
     * Flash validation errors + submitted input, then redirect back to the form.
     */
    protected function failValidation(string $redirectTo, array $input = []): never
    {
        unset($input['password'], $input['password_confirmation'], $input[Csrf::INPUT_NAME]);
        Session::flash('errors', $this->validator->errors());
        Session::flash('old', $input);
        Response::redirect($redirectTo);
    }

    private function renderView(string $view, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require view_path($view);

        return (string) ob_get_clean();
    }
}
