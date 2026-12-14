<?php

namespace Drupal\hello_module\Controller;

use Drupal\Core\Controller\ControllerBase;

class HelloController extends ControllerBase {

  public function content() {
    return [
      '#markup' => 'Hello! Welcome to my first custom Drupal page.',
    ];
  }

}