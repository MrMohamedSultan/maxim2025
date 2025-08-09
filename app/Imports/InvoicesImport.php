<?php

namespace App\Imports;

use App\Models\Clients;
use App\Models\Product;
use App\Models\Invoice;
use App\Models\InvoicePayments;
use App\Models\InvoiceProduct;
use App\Models\Operation;
use App\Models\Entry;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class InvoicesImport implements ToModel ,WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $product = Product::where('code',$row['productcode'])->first();
        if ($product == '') {
            $product = Product::create([
                'title' => $row['productcode'] ?? 00,
                'code' => $row['productcode'],
                'category_id' => $row['category_id']
            ]);
        }
        if ($row['type'] == 'rent') {
            $single_cost = $product->purchaseItem != '' ? $product->purchaseItem->Price * $request['Amount'][$i] : 0;
            if ($single_cost > $product->saleRentCost('sale')) {
                $single_cost = $product->saleRentCost('sale');
            }
        } else {
            $productC_cost = $product->saleRentCost();
        }

        $client = Clients::where('name',$row['clientname'])->first();
        if ($product != '' && $row['clientname'] != '') {
            if ($client == '') {
                $client = Clients::create([
                    'Name' => $row['clientname'],
                ]);
            }
            $invoice = Invoice::find($row['id']);
            if ($invoice == '') {
                $invoice = Invoice::create([
                    'id'              => $row['id'],
                    'Type'              => $row['type'],
                    'Status'            => 'new',
                    'InvoiceDate'       => date('Y-m-d', strtotime($row['date'])),
                    'productType'       => 'dress',
                    'DeliverDate'       => date('Y-m-d', strtotime($row['date'])),
                    'Notes'             => $row['productcode'],
                    'Total'             => $row['total'] ?? $row['paid'],
                    'ClientID'          => $client->id,
                    'branch_id'         => $row['branch_id'],
                    'EmployeeID'        => auth()->user()->id,
                    'Discount'          => 0,
                    'totalAfterTaxes'   => $row['total'] ?? $row['paid'],
                    'cate'              => $product['category_id']
                ]);
            }
            /**
             * تسجيل استحقاق عملية التأجير او البيع
             */
            //Insert into operations
            $operation = Operation::create([
                'comment' => 'استحقاق كامل قيمة فاتورة التأجير رقم: '.$invoice->id.' على العميل: '.$client->Name,
                'date' => $invoice->InvoiceDate,
                'linked_id' => $invoice->id,
                'type' => 'rent',
                'settlement' => 0
            ]);

            //Insert into entries
            $details = [
                'operation_id' => $operation->id,
                'debit' => $invoice->Total + $invoice->voucherTax + $invoice->lines_taxes,
                'account_tree_id' => 25,
                'branch_id' => $invoice->branch_id,
                'notes' => 'استحقاق كامل قيمة فاتورة التأجير رقم: '.$invoice->id.' على العميل: '.$client->Name
            ];
            Entry::create($details);

            $details = [
                'operation_id' => $operation->id,
                'credit' => $invoice->Total,
                'account_tree_id' => $row['type'] == 'rent' ? 319 : 318,
                'branch_id' => $invoice->branch_id,
                'notes' => 'استحقاق كامل قيمة فاتورة التأجير رقم: '.$invoice->id.' على العميل: '.$client->Name
            ];
            Entry::create($details);

            $payment = InvoicePayments::create([
                'PaymentDate' => $invoice->InvoiceDate,
                'InvoiceID'   => $invoice->id,
                'ClientID'    => $invoice->ClientID,
                'EmployeeID'  => $invoice->EmployeeID,
                'amount'      => $row['paid'],
                'safeID'      => 1,
                'Status'      => $invoice->Status,
                'Type'        => $invoice->Type,
                'branch_id' => $invoice['branch_id'],
                'paymentMethod' => 'cash'
            ]);
            //Insert into operations
            $operation = Operation::create([
                'comment' => 'تسجيل تحصيل أموال من فاتورة رقم '.$invoice->id.' الخاصة بالعميل: '.$invoice->client->Name,
                'date' => $payment->PaymentDate,
                'linked_id' => $invoice->id,
                'type' => $invoice->Type,
                'settlement' => 0
            ]);
            //Insert into entries
            $details = [
                'operation_id' => $operation->id,
                'debit' => $payment->amount,
                'account_tree_id' => $payment->safe->account->id,
                'branch_id' => $payment->branch_id,
                'notes' => 'تسجيل تحصيل أموال من فاتورة رقم '.$invoice->id.' الخاصة بالعميل: '.$invoice->client->Name
            ];
            Entry::create($details);

            $details = [
                'operation_id' => $operation->id,
                'credit' => $payment->amount,
                'account_tree_id' => 25,
                'branch_id' => $payment->branch_id,
                'notes' => 'تسجيل تحصيل أموال من فاتورة رقم '.$invoice->id.' الخاصة بالعميل: '.$invoice->client->Name
            ];
            Entry::create($details);

            return new InvoiceProduct([
                'product_cate_id' =>$product->category_id,
                'invoice_type' =>$invoice->Type,
                'InvoiceID' => $invoice->id,
                'ProductID' => $product->id,
                'price' =>$row['total'] ?? 0,
                'amount' => 1,
                'rent_cost' => isset($productC_cost) ? round($productC_cost,2) : '',
                'sales_cost' => isset($single_cost) ? round($single_cost,2) : '',
                'total' =>$row['total'] ?? 0,

                'lineDiscountPrice' => 0,
                'lineTotalPrice' => $row['total'],
                'lineNetPrice' => $row['total'],
                'lineTaxType' => '',
                'lineTax' => 0,
                'lineNetPriceWithTax' => $row['total'],
                'lineDiscountPriceForUnit' => 0,
                'lineAllowdDiscountPrice' => 0,
                'lineAllowdDiscountForUnit' => 0,
                'lineTotalAfterAllDiscounts' => $row['total'],
                'lineTaxesAmount' => 0,
                'branch_id' => $invoice['branch_id'],

            ]);

        }
    }

    public function headingRow(): int
    {
        return 1;
    }
}
