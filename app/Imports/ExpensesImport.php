<?php

namespace App\Imports;

use App\Models\Expenses;
use App\Models\SafesBanks;
use App\Models\Operation;
use App\Models\Entry;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ExpensesImport implements ToModel ,WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {


        $data['month'] = date('m',strtotime($row['expense_date']));
        $data['year'] = date('Y',strtotime($row['expense_date']));
        $data['UID'] = auth()->user()->id;
        $data['branch_id'] = $row['branch_id'];
        $data['ExpenseDate'] = date('Y-m-d', strtotime($row['expense_date']));
        $data['Expense'] = $row['expense'];
        $data['Des'] = $row['des'];
        $data['Type'] = $row['type'];
        $data['paymentMethod'] = $row['payment_method'];
        $data['safe_id'] = $row['safe_id'];
        $safe = SafesBanks::find($row['safe_id']);
        $expense = Expenses::create($data);
        /**
         * تسجيل قيد المصروف
         */
        //Insert into operations
        $operation = Operation::create([
            'comment' => 'تسجيل قيد المصروف رقم '.$expense->id,
            'date' => $expense->ExpenseDate,
            'linked_id' => $expense->id,
            'type' => 'expense',
            'settlement' => 0
        ]);

        //Insert into entries
        $details = [
            'operation_id' => $operation->id,
            'debit' => $expense->Expense,
            'account_tree_id' => $expense->expensesType->account->subs()->where('branch_id',$expense->branch_id)->first()->id,
            'notes' => 'تسجيل قيد المصروف رقم '.$expense->id
        ];
        Entry::create($details);

        $creditAccount = $expense->safe->account->id;

        $details = [
            'operation_id' => $operation->id,
            'credit' => $expense->Expense,
            'account_tree_id' => $creditAccount,
            'notes' => 'تسجيل قيد المصروف رقم '.$expense->id
        ];
        return new Entry($details);

    }

    public function headingRow(): int
    {
        return 1;
    }
}
