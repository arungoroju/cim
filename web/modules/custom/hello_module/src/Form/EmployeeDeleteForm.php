<?php

namespace Drupal\hello_module\Form;

use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;

class EmployeeDeleteForm extends ConfirmFormBase {

  protected $employeeId;

  public function getFormId() {
    return 'employee_delete_form';
  }

  public function getQuestion() {
    return $this->t('Are you sure you want to delete this employee?');
  }

  public function getCancelUrl() {
    return Url::fromRoute('hello_module.employee_list');
  }

  public function getConfirmText() {
    return $this->t('Delete');
  }

  public function buildForm(array $form, FormStateInterface $form_state, $id = NULL) {
    $this->employeeId = $id;
    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    \Drupal::database()
      ->delete('employee_details')
      ->condition('id', $this->employeeId)
      ->execute();

    $this->messenger()->addMessage($this->t('Employee deleted successfully.'));

    $form_state->setRedirect('hello_module.employee_list');
  }

}
