<?php

namespace Drupal\hello_module\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

class EmployeeForm extends FormBase {

  public function getFormId() {
    return 'employee_registration_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {

    $form['employee_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Employee Name'),
      '#required' => TRUE,
    ];

    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Email Address'),
      '#required' => TRUE,
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Register'),
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {

    $name = $form_state->getValue('employee_name');
    $email = $form_state->getValue('email');

    \Drupal::database()->insert('employee_details')
      ->fields([
        'name' => $name,
        'email' => $email,
      ])
      ->execute();

    $this->messenger()->addMessage('Employee registered successfully!');
  }

}
