<?php

namespace App\Core;

use Smarty;

class View {
    public static function render($template, $data = []) {
        $smarty = new Smarty();

        $smarty->setTemplateDir(__DIR__ . '/../../templates/');
        $smarty->setCompileDir(__DIR__ . '/../../templates_c/');

        foreach ($data as $key => $value) {
            $smarty->assign($key, $value);
        }

        $content = $smarty->fetch($template . '.tpl');

        $smarty->assign('content', $content);

        $smarty->display('layouts/main.tpl');
    }
}