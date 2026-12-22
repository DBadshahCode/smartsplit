<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ExpenseType as ExpenseTypeModel;

class ExpenseType extends BaseController
{
    protected ExpenseTypeModel $expenseTypeModel;

    public function __construct()
    {
        $this->expenseTypeModel = new ExpenseTypeModel();
    }

    // Load main page
    public function index()
    {
        return view('expensetype/index', $this->viewData([
            'pageTitle' => 'Expense Types'
        ]));
    }

    public function getExpenseTypes()
    {
        return $this->response->setJSON([
            'data' => $this->expenseTypeModel->findAll(),
        ]);
    }

    public function addExpenseType()
    {
        if (($this->currentUser['role'] ?? '') !== 'admin') {
            return $this->forbidden('Admin privileges required to add expense types.');
        }

        $data = $this->request->getPost([
            'name',
            'description',
            'split_method',
            'is_active',
        ]);

        if (! $this->expenseTypeModel->insert($data)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => 'error',
                    'errors' => $this->expenseTypeModel->errors(),
                ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Expense type created successfully.',
            'id' => $this->expenseTypeModel->getInsertID(),
        ]);
    }

    public function deleteExpenseType(int $id)
    {
        if (($this->currentUser['role'] ?? '') !== 'admin') {
            return $this->forbidden('Admin privileges required to delete expense types.');
        }

        if ($this->expenseTypeModel->find($id) === null) {
            return $this->notFound('Expense type not found.');
        }

        $inUse = db_connect()->table('expenses')
            ->where('expense_type_id', $id)
            ->countAllResults();

        if ($inUse > 0) {
            return $this->jsonError(
                'Cannot delete this expense type because it is used by existing expenses.',
                409
            );
        }

        if (! $this->expenseTypeModel->delete($id)) {
            return $this->serverError('Failed to delete expense type.');
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Expense type deleted successfully.',
        ]);
    }
}
