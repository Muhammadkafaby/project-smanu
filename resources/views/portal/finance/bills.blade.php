@extends('portal.layout')

@section('content')
    <div class="space-y-8">
        <div>
            <h3 class="text-lg font-semibold mb-2">Tagihan Akan Datang</h3>
            @include('portal.finance.partials.bills_table', ['bills' => $upcomingBills])
        </div>
        <div>
            <h3 class="text-lg font-semibold mb-2 text-red-600">Tagihan Jatuh Tempo (Tunggakan)</h3>
            @include('portal.finance.partials.bills_table', ['bills' => $dueBills])
        </div>
        <div>
            <h3 class="text-lg font-semibold mb-2 text-green-600">Tagihan Lunas</h3>
            @include('portal.finance.partials.bills_table', ['bills' => $paidBills])
        </div>
    </div>
@endsection