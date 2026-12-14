<?php
namespace Drupal\hello_module\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;

class EmployeeApiController extends ControllerBase {

  public function getEmployees() {

    $employees = \Drupal::database()
      ->select('employee_details', 'e')
      ->fields('e', ['id', 'name', 'email'])
      ->execute()
      ->fetchAll();

    $data = [];

    foreach ($employees as $employee) {
      $data[] = [
        'id' => $employee->id,
        'name' => $employee->name,
        'email' => $employee->email,
      ];
    }

    return new JsonResponse($data);
  }

}