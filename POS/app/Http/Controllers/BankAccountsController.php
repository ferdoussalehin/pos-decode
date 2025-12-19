<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\BankAccount;
use App\Transaction;
use App\Income;
use App\Expense;
use App\User;
use Illuminate\Support\Facades\Auth;

class BankAccountsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if(Auth::user()->account == 1) {
                return $next($request);
            } else {
                return redirect()->back();
            }
        });
    }

    public function getBankAccountsList(Request $request)
    {
        $user = \Auth::user();

        $datalist = BankAccount::orderBy('updated_at','desc')->paginate(20);

        if($request->ifajax == 1)
        {
            return response()->json(['datalist'=>$data_list]);
        }

        return view('backend.bank_accounts.bank-accounts-list',compact('datalist','user'));
    }
    public function addNewBankAccount(Request $request)
    {
        $data = new BankAccount;
        $data->bank_name = $request->bank_name;
    	$data->account_no = $request->account_no;
    	$data->account_name = $request->account_name;
    	$data->branch = $request->branch;
    	$data->router_no = $request->router_no;

        $data->save();
        // dd($data);
        return back()->with('success', 'Data added successfully.');
    }

    public function getBankAccountsDetail($bank_account_id)
    {
        $transaction_list = Transaction::where('bank_account_id', $bank_account_id)->paginate(20);
        $bank = BankAccount::find($bank_account_id);
        // dd($transaction_list);
        return view('backend.bank_accounts.bank-accounts-detail',compact('transaction_list', 'bank'));
    }

    public function getTransactionList(Request $request)
    {
        $transaction_list = Transaction::paginate(20);
        return view('backend.bank_accounts.transactions-list',compact('transaction_list'));
  
    }

    public function addTransaction()
    {
        $banks = BankAccount::all();
        return view('backend.bank_accounts.add-transactions', compact('banks'));
    }

    public function storeTransaction(Request $request)
    {

        $transaction = new Transaction;

        $transaction->serial_no = $request->transaction_id;
        $transaction->date = $request->transaction_date;
    	$transaction->note = $request->add_transaction_note;
    	$transaction->transaction_type = $request->add_transaction_type;
    	$transaction->amount = $request->add_transaction_amount;
    	$transaction->bank_account_id = $request->bank_account_id;

    	$transaction->save();

        return back()->with('success', 'Data added successfully.');
    }

    public function getIncomeList()
    {
        $income_list = Income::all();

        return view('backend.income_expense.income-list', compact('income_list'));
    }

    public function getExpenseList()
    {
        $expense_list = Expense::all();

        return view('backend.income_expense.expense-list', compact('expense_list'));
    }

    public function addIncome()
    {
        $banks = BankAccount::all();
        return view('backend.income_expense.add-income', compact('banks'));
    } 
    public function deleteIncome($id)
    {
        $delete = Income::where('id', $id)->delete();
        if($delete) {
            Transaction::where('serial_no', 'IN-'.$id)->delete();
        }
        return back()->with('success', 'Data deleted successfully.');
    }
    public function deleteExpense($id)
    {
        $delete = Expense::where('id', $id)->delete();
        if($delete) {
            Transaction::where('serial_no', 'EX-'.$id)->delete();
        }
        return back()->with('success', 'Data deleted successfully.');
    }
    public function editIncome()
    {
        $banks = BankAccount::all();
        return view('backend.income_expense.edit-income', compact('banks'));
    }
    
    public function addExpense()
    {
        $banks = BankAccount::all();
        $employees = User::where('user_role', 'employee')->get();
        return view('backend.income_expense.add-expense', compact('banks', 'employees'));
    }
    
    public function storeIncome(Request $request)
    {

        $income = new Income;

        $income->ref_no = $request->ref_no;
        $income->date = $request->transaction_date;
    	$income->note = $request->add_transaction_note;
    	$income->amount = $request->add_transaction_amount;
    	$income->bank_account_id = $request->bank_account_id;

    	$income->save();
        $incomeId = $income->id;

        $transaction = new Transaction;

        $transaction->serial_no = 'IN-'.$incomeId;
        $transaction->date = $request->transaction_date;
    	$transaction->note = 'Income';
    	$transaction->transaction_type = 'Cr';
    	$transaction->amount = $request->add_transaction_amount;
    	$transaction->bank_account_id = $request->bank_account_id;

    	$transaction->save();

        return back()->with('success', 'Data added successfully.');
    }

    public function storeExpense(Request $request)
    {
        // dd($request->all());

        $income = new Expense;

        $income->ref_no = $request->ref_no;
        $income->date = $request->transaction_date;
    	$income->note = $request->add_transaction_note;
    	$income->amount = $request->add_transaction_amount;
    	$income->expense_category = $request->expense_category;
    	$income->bank_account_id = $request->bank_account_id;
    	$income->employee_id = $request->employee_id;

    	$income->save();
        $incomeId = $income->id;

        $transaction = new Transaction;

        $transaction->serial_no = 'EX-'.$incomeId;
        $transaction->date = $request->transaction_date;
    	$transaction->note = 'Expense';
    	$transaction->transaction_type = 'Dr';
    	$transaction->amount = $request->add_transaction_amount;
    	$transaction->bank_account_id = $request->bank_account_id;

    	$transaction->save();

        return back()->with('success', 'Data added successfully.');
    }

}
