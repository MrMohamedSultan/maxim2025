<?php
    if (isset($type)) {
        $edit = 1;
        if ($type == 'view') {
            $edit = 0;
        }
    } else {
        $edit = 1;
    }
?>

<div class="row">
    <div class="col-12">
        <div class="divider divider-center mt-4 mb-2">
            <div class="divider-text">
                مقاسات الفستان
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="SleeveLength">طول الكم:</label>
            @if($edit == 1)
                {{Form::text('SleeveLength',isset($invoice) ? $invoice['SleeveLength'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['SleeveLength'] != '' ? $invoice['SleeveLength'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="AlZand"> الزند:</label>
            @if($edit == 1)
                {{Form::text('AlZand',isset($invoice) ? $invoice['AlZand'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['AlZand'] != '' ? $invoice['AlZand'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="ShoulderWidth"> عرض الكتف:</label>
            @if($edit == 1)
                {{Form::text('ShoulderWidth',isset($invoice) ? $invoice['ShoulderWidth'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['ShoulderWidth'] != '' ? $invoice['ShoulderWidth'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="Chest"> الصدر:</label>
            @if($edit == 1)
                {{Form::text('Chest',isset($invoice) ? $invoice['Chest'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['Chest'] != '' ? $invoice['Chest'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="Bracelets"> الأساور:</label>
            @if($edit == 1)
                {{Form::text('Bracelets',isset($invoice) ? $invoice['Bracelets'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['Bracelets'] != '' ? $invoice['Bracelets'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="Central"> الوسط:</label>
            @if($edit == 1)
                {{Form::text('Central',isset($invoice) ? $invoice['Central'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['Central'] != '' ? $invoice['Central'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="ChestLength"> طول الصدر:</label>
            @if($edit == 1)
                {{Form::text('ChestLength',isset($invoice) ? $invoice['ChestLength'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['ChestLength'] != '' ? $invoice['ChestLength'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="Corsage"> الكورساج:</label>
            @if($edit == 1)
                {{Form::text('Corsage',isset($invoice) ? $invoice['Corsage'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['Corsage'] != '' ? $invoice['Corsage'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="TotalLength"> الطول الكلي:</label>
            @if($edit == 1)
                {{Form::text('TotalLength',isset($invoice) ? $invoice['TotalLength'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['TotalLength'] != '' ? $invoice['TotalLength'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="Back"> الهنش:</label>
            @if($edit == 1)
                {{Form::text('Back',isset($invoice) ? $invoice['Back'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['Back'] != '' ? $invoice['Back'] : '-'}}
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-1">
            <label class="form-label" for="DressSize"> مقاس الفستان:</label>
            @if($edit == 1)
                {{Form::text('DressSize',isset($invoice) ? $invoice['DressSize'] : '',['class'=>'form-control'])}}
            @else
                {{$invoice['DressSize'] != '' ? $invoice['DressSize'] : '-'}}
            @endif
        </div>
    </div>
</div>
