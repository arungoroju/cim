<?php
namespace Drupal\hello_module\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Link;
use Drupal\Core\Url;

class EmployeeController extends ControllerBase {

  public function list() {

    $employees = \Drupal::database()
      ->select('employee_details', 'e')
      ->fields('e', ['id', 'name', 'email'])
      ->execute()
      ->fetchAll();

    $rows = [];

    foreach ($employees as $employee) {

      $delete_link = Link::fromTextAndUrl(
        'Delete',
        Url::fromRoute('hello_module.employee_delete', [
          'id' => $employee->id,
        ])
      );

      $rows[] = [
        $employee->id,
        $employee->name,
        $employee->email,
        [
          'data' => $delete_link->toRenderable(),
        ],
      ];
    }

    return [
      '#type' => 'table',
      '#header' => ['ID', 'Employee Name', 'Email', 'Action'],
      '#rows' => $rows,
      '#empty' => 'No employees registered yet.',
    ];
  }

}
