<?php
function getAccountsTreeOptions($listType = null,$choosenId = null) {
    // return  App\Models\AccountTree::where('account_name','صنف جديد من البوب اب2')->get();
    $finalHTML = '';
    if (isset($listType)) {
        if ($listType == 'zeroChoice') {
            $finalHTML .= '<option value="0">لا يوجد حساب رئيسي</option>';
        }
    }
    if (isset($choosenId)) {
        $choosen = $choosenId;
    } else {
        $choosen = '';
    }
    $mainAccountsList =  App\Models\AccountTree::where('mainAcc_id','0')->get();
    foreach ($mainAccountsList as $mainK => $mainV) {
        //level 1 accounts list
        if ($choosen == $mainV['id']) {
            $selected = 'selected';
        } else {
            $selected = '';
        }
        $finalHTML .= '<option value="'.$mainV['id'].'" '.$selected.'>- '.$mainV['account_name'].'</option>';
        $level2AccountsList =  App\Models\AccountTree::where('mainAcc_id',$mainV['id'])->get();
        foreach ($level2AccountsList as $level2K => $level2V) {
            //level 2 accounts list
            if ($choosen == $level2V['id']) {
                $selected = 'selected';
            } else {
                $selected = '';
            }
            $finalHTML .= '<option value="'.$level2V['id'].'" '.$selected.'>-- '.$level2V['account_name'].'</option>';
            $level3AccountsList =  App\Models\AccountTree::where('mainAcc_id',$level2V['id'])->get();
            foreach ($level3AccountsList as $level3K => $level3V) {
                if (!in_array($level2V['id'],['27','26','25','24','23','22','50','51','52','53','54','56','57'])) {
                    //level 3 accounts list
                    if ($choosen == $level3V['id']) {
                        $selected = 'selected';
                    } else {
                        $selected = '';
                    }
                    $finalHTML .= '<option value="'.$level3V['id'].'" '.$selected.'>--- '.$level3V['account_name'].'</option>';
                    if (!in_array($level3V['id'],['27','26','25','24','23','22','50','51','52','53','54','56','57'])) {
                        $level4AccountsList =  App\Models\AccountTree::where('mainAcc_id',$level3V['id'])->get();
                        foreach ($level4AccountsList as $level4K => $level4V) {
                            //level 4 accounts list
                            if ($choosen == $level4V['id']) {
                                $selected = 'selected';
                            } else {
                                $selected = '';
                            }
                            $finalHTML .= '<option value="'.$level4V['id'].'" '.$selected.'>---- '.$level4V['account_name'].'</option>';
                            // $level3AccountsList =  App\Models\AccountTree::where('mainAcc_id',$level3V['id'])->get();
                        }
                    }
                }
            }
        }
    }
    return $finalHTML;
}

function getAccountsTreeOptionsList($listType = null,$choosenId = null) {
    // return  App\Models\AccountTree::where('account_name','فساتين زفاف بيضاء')->get();
    $list = [];
    if (isset($listType)) {
        if ($listType == 'zeroChoice') {
            $list['0'] = 'لا يوجد حساب رئيسي';
        }
    }
    //level 1 accounts list
    $mainAccountsList =  App\Models\AccountTree::where('mainAcc_id','0')->get();
    foreach ($mainAccountsList as $mainK => $mainV) {
        $list[$mainV->id] = '- '.$mainV->account_name;

        //level 2 accounts list
        $level2AccountsList =  App\Models\AccountTree::where('mainAcc_id',$mainV['id'])->get();
        foreach ($level2AccountsList as $level2K => $level2V) {
            $list[$level2V->id] = '-- '.$level2V->account_name;

            // if (!in_array($level2V['id'],['27','26','25','24','23','22','50','51','52','53','54','56','57'])) {
                //level 3 accounts list
                $level3AccountsList =  App\Models\AccountTree::where('mainAcc_id',$level2V['id'])->get();
                foreach ($level3AccountsList as $level3K => $level3V) {
                    $list[$level3V->id] = '--- '.$level3V->account_name;
                    // if (!in_array($level3V['id'],['27','26','25','24','23','22','50','51','52','53','54','56','57'])) {

                        //level 4 accounts list
                        $level4AccountsList =  App\Models\AccountTree::where('mainAcc_id',$level3V['id'])->get();
                        foreach ($level4AccountsList as $level4K => $level4V) {
                            $list[$level4V->id] = '---- '.$level4V->account_name;

                            //level 5 accounts list
                            $level5AccountsList =  App\Models\AccountTree::where('mainAcc_id',$level3V['id'])->get();
                            foreach ($level5AccountsList as $level5K => $level5V) {
                                $list[$level5V->id] = '----- '.$level5V->account_name;
                            }
                        }
                    // }
                }
            // }
        }
    }
    return $list;
}

function getAccountsTreeSubs($account_id) {
    $result = [
        'main_account' => '',
        'subs' => []
    ];
    $mainAccount =  App\Models\AccountTree::find($account_id);
    if ($mainAccount != '') {
        $result['main_account'] = $mainAccount;
        $subAccounts =  App\Models\AccountTree::where('mainAcc_id',$account_id)->orderBy('id','desc')->get();
        if (count($subAccounts) > 0) {
            $result['subs'] = $subAccounts;
        }
    }
    return $result;
}
function getSubAccountIds($account_id) {
    $result = [];
    $mainAccount =  App\Models\AccountTree::find($account_id);
    if ($mainAccount != '') {
        // $subAccounts =  App\Models\AccountTree::where('mainAcc_id',$account_id)->orderBy('id','desc')->get();
        // if (count($subAccounts) > 0) {
        //     foreach ($subAccounts as $key => $subAccount) {
        //         $result[] = $subAccount->id;
        //         getSubAccountIds($subAccount->id);
        //     }
        // }
        $subAccounts =  App\Models\AccountTree::where('mainAcc_id',$account_id)->orderBy('id','desc')->get();
        if (count($subAccounts) > 0) {
            foreach ($subAccounts as $key => $subAccount) {
                $result[] = $subAccount->id;
                $subAccounts2 =  App\Models\AccountTree::where('mainAcc_id',$subAccount->id)->orderBy('id','desc')->get();
                if (count($subAccounts2) > 0) {
                    foreach ($subAccounts2 as $key => $subAccount2) {
                        $result[] = $subAccount2->id;
                        $subAccounts3 =  App\Models\AccountTree::where('mainAcc_id',$subAccount2->id)->orderBy('id','desc')->get();
                        if (count($subAccounts3) > 0) {
                            foreach ($subAccounts3 as $key => $subAccount3) {
                                $result[] = $subAccount3->id;
                            }
                        }
                    }
                }
            }
        }

    }
    return $result;
}
function getBranchAccountIdForThisType($main_account_id,$branch_id,$branch_account_type,$credit_debit = 'Credit') {
    $branch_account_id = '';
    $the_main_account = App\Models\AccountTree::find($main_account_id);
    if ($the_main_account != '') {
        $found = 0;
        foreach ($the_main_account->subs as $key => $value) {
            if ($value->linked_id == $branch_id && $branch_account_type == $value->type) {
                $found = 1;
                $branch_account_id = $value->id;
                break;
            }
        }
        if ($found == 0) {
            createAccountInTree($main_account_id,
                                'فرع: '.$branch->name.' ('.$name.')',
                                $credit_debit, $branch->id, $branch->id, $type);
            $create_branch_account = App\Models\AccountTree::create([
                'mainAcc_id' => $main_account_id,
                'linked_id' => $branch_id,
                'type' => $branch_account_type
            ]);
            $branch_account_id = $create_branch_account->id;
        }
    }
    return $branch_account_id;
}
function safeTypes($lang = null,$partener = 'yes')
{
    $all_safes_acc_id = getSettingValue('all_safes_acc_id');
    $list = [];
    if ($all_safes_acc_id != '') {
        $list = App\Models\AccountTree::where('mainAcc_id',$all_safes_acc_id)->pluck('account_name','id')->all();
    }
    if ($partener == 'yes') {
        $list['partener'] = 'جاري الشريك';
    }

    return $list;
}
function clientsTypes()
{
    $clients_main_acc_id = getSettingValue('clients_main_acc_id');
    $list = [];
    if ($clients_main_acc_id != '') {
        $list = App\Models\AccountTree::where('mainAcc_id',$clients_main_acc_id)->get();
    }

    return $list;
}
function createAccountInTree($mainAcc_id, $account_name, $accountType, $branch_id, $linked_id, $type) {
    $new_account = App\Models\AccountTree::create([
        'mainAcc_id' => $mainAcc_id,
        'account_name' => $account_name,
        'accountType' => $accountType,
        'branch_id' => $branch_id,
        'linked_id' => $linked_id,
        'type' => $type
    ]);
    // return $new_account;
}

function currentInvoiceId($type = 'invoice')
{
    if ($type == 'purchase') {
        $invoice = App\Models\Purchase::orderBy('id','desc')->first();
    } else {
        $invoice = App\Models\Invoice::orderBy('id','desc')->first();
    }

    if ($invoice != '') {
        $id = $invoice->id;
    } else {
        $id = 0;
    }

    $id++;
    return $id;
}



function getAvailableSafesList($type = null)
{
    $safes = App\Models\SafesBanks::where('mainAcc_id',$type)->orderBy('title','asc')->pluck('title','id')->all();
    // if ($type != null) {
    //     if ($type == 'partener') {
    //         $parteners = App\Partner::orderBy('id','desc')->get();
    //         $safes = [];
    //         foreach ($parteners as $key => $value) {
    //             $safes[$value->account->id] = $value->name;
    //         }
    //     } else {
    //         $safes = App\Models\SafesBanks::where('type',$type)->orderBy('name','asc')->pluck('name','id')->all();
    //     }
    // }
    return $safes;
}


function submitEntry($date,
                    $comment,
                    $likedID,
                    $type,
                    $debitAccounts,
                    $debitAmounts,
                    $creditAccounts,
                    $creditAmounts,
                    $CreditNotes = null,
                    $DebitNotes = null,
                    $settlement = 0,
                    $branch_id = null){

    //Insert into operations
    $operation = App\Models\Operation::create([
        'comment' => $comment,
        'date' => $date,
        'linked_id' => $likedID,
        'type' => $type,
        'settlement' => $settlement
    ]);

    //Insert into entries
    if ($operation) {
        for ($i=0; $i <count($debitAccounts) ; $i++) {
            $details = [
                'operation_id' => $operation->id,
                'debit' => $debitAmounts[$i],
                'account_tree_id' => $debitAccounts[$i],
                'branch_id' => $branch_id,
            ];
            if ($DebitNotes != null) {
                $details['notes'] = $DebitNotes[$i];
            }
            App\Models\Entry::create($details);
        }

        for ($i=0; $i <count($creditAccounts) ; $i++) {
            $details = [
                'operation_id' => $operation->id,
                'credit' => $creditAmounts[$i],
                'account_tree_id' => $creditAccounts[$i],
                'branch_id' => $branch_id,
            ];
            if ($CreditNotes != null) {
                $details['notes'] = $CreditNotes[$i];
            }
            App\Models\Entry::create($details);
        }
        return $operation->id;
    }

    return 0;

}

function updateEntry(
                    $operation_id,
                    $date,
                    $comment,
                    $likedID,
                    $type,
                    $debitAccounts,
                    $debitAmounts,
                    $creditAccounts,
                    $creditAmounts,
                    $CreditNotes = null,
                    $DebitNotes = null,
                    $settlement = 0){
    //Insert into operations
    $operation = App\Models\Operation::find($operation_id);

    //Insert into entries
    if ($operation) {
        $operation->status = 1;
        $operation->update();

        if (count($operation->entries) > 0) {
            $operation->entries()->delete();
        }

        for ($i=0; $i <count($debitAccounts) ; $i++) {
            $details = [
                'operation_id' => $operation->id,
                'debit' => $debitAmounts[$i],
                'account_tree_id' => $debitAccounts[$i],
            ];
            if ($DebitNotes != null) {
                $details['notes'] = $DebitNotes[$i];
            }
            App\Models\Entry::create($details);
        }

        for ($i=0; $i <count($creditAccounts) ; $i++) {
            $details = [
                'operation_id' => $operation->id,
                'credit' => $creditAmounts[$i],
                'account_tree_id' => $creditAccounts[$i],
            ];
            if ($CreditNotes != null) {
                $details['notes'] = $CreditNotes[$i];
            }
            App\Models\Entry::create($details);
        }
    }
    return $operation['id'];
}

function deleteEntries($operationId)
{
    if ($operationId != null) {
        $Operation = App\Models\Operation::find($operationId);
        if ($Operation != '') {
            if ($Operation->entries()->count() > 0) {
                $Operation->entries()->delete();
            }
            $Operation->delete();
        }
    }
}


function checkProductAccountInBranch($product_id, $branch_id)
{
    $product = App\Models\Product::find($product_id);
    $category = $product->category;
    $category_account_for_branch = '';
    if ($category->account() != '') {
        foreach ($category->account()->subs as $key => $value) {
            if ($value->branch_id == $branch_id) {
                $category_account_for_branch = $value;
            }
        }
    }

    $account = App\Models\AccountTree::where('type','product_inventory_'.$product_id)->where('branch_id',$branch_id)->first();
    if ($account == '') {
        if ($category_account_for_branch != '') {
            $new_account = App\Models\AccountTree::create([
                'mainAcc_id' => $category_account_for_branch->id,
                'account_name' => 'مخزون: '.$product->title.' ('.$product->code.')',
                'accountType' => 'Debit',
                'branch_id' => $branch_id,
                'linked_id' => $product_id,
                'type' => 'product_inventory_'.$product_id
            ]);
        }
    }
    return $account;
}
